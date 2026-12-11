<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrudErrors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\ContactPerson;
use App\Models\Event;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    use HandlesAdminCrudErrors;

    public function index(): View
    {
        return view('admin.events.index', [
            'events' => Event::query()->with('contactPerson')->orderBy('starts_at')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event([
                'starts_at' => now()->addDays(7)->setTime(19, 0),
                'is_published' => true,
            ]),
            'contacts' => ContactPerson::query()->active()->get(),
        ]);
    }

    public function store(EventRequest $request, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($request, $images): RedirectResponse {
            $data = $request->validated();
            $thumbnailPath = null;
            $initialPool = [];

            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $images->storeOptimizedUpload($request->file('thumbnail'), 'events');
                $initialPool[] = $thumbnailPath;
            }

            $gallery = $images->syncGallery(
                existingPaths: $initialPool,
                orderedExisting: $initialPool,
                removePaths: [],
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'events/gallery',
                hasOrderField: false
            );

            if ($thumbnailPath === null && $gallery !== []) {
                $thumbnailPath = $gallery[0];
            }

            Event::create([
                'title' => $data['title'],
                'slug' => $this->resolveSlug($data['slug'] ?? null, $data['title']),
                'thumbnail_path' => $thumbnailPath,
                'thumbnail_alt' => $data['thumbnail_alt'] ?? $data['title'],
                'gallery_images' => $gallery,
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'venue_name' => $data['venue_name'],
                'address' => $data['address'],
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'] ?? null,
                'external_url' => $data['external_url'] ?? null,
                'external_link_label' => $data['external_link_label'] ?? null,
                'contact_person_id' => $data['contact_person_id'] ?? null,
                'is_published' => $request->boolean('is_published'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.events.index')
                ->with('status', 'Acara gereja berhasil ditambahkan.');
        });
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', [
            'event' => $event,
            'contacts' => ContactPerson::query()->active()->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($request, $event, $images): RedirectResponse {
            $data = $request->validated();
            $existingPool = array_values(array_unique(array_filter(array_merge(
                $event->thumbnail_path ? [$event->thumbnail_path] : [],
                is_array($event->gallery_images) ? $event->gallery_images : []
            ))));

            $removePaths = (array) $request->input('gallery_remove', []);

            if ($request->boolean('remove_thumbnail') && $event->thumbnail_path) {
                $removePaths[] = $event->thumbnail_path;
            }

            $gallery = $images->syncGallery(
                existingPaths: $existingPool,
                orderedExisting: (array) $request->input('gallery_order', []),
                removePaths: $removePaths,
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'events/gallery',
                hasOrderField: $request->boolean('gallery_order_submitted')
            );

            $thumbnailPath = $event->thumbnail_path;
            $selectedThumb = trim((string) $request->input('selected_thumbnail', ''));

            if ($selectedThumb !== '' && in_array($selectedThumb, $gallery, true)) {
                $thumbnailPath = $selectedThumb;
            }

            if ($request->hasFile('thumbnail')) {
                $previousThumb = $event->thumbnail_path;
                $images->deleteManagedUpload($previousThumb);
                $thumbnailPath = $images->storeOptimizedUpload($request->file('thumbnail'), 'events');
                $filteredGallery = array_values(array_filter(
                    $gallery,
                    static fn (string $item): bool => $item !== $previousThumb
                ));
                $gallery = array_values(array_unique(array_merge([$thumbnailPath], $filteredGallery)));
            } elseif ($thumbnailPath !== null && ! in_array($thumbnailPath, $gallery, true)) {
                $thumbnailPath = $gallery[0] ?? null;
            }

            $event->update([
                'title' => $data['title'],
                'slug' => $this->resolveSlug($data['slug'] ?? $event->slug, $data['title'], $event->id),
                'thumbnail_path' => $thumbnailPath,
                'thumbnail_alt' => $data['thumbnail_alt'] ?? $data['title'],
                'gallery_images' => $gallery,
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'venue_name' => $data['venue_name'],
                'address' => $data['address'],
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'] ?? null,
                'external_url' => $data['external_url'] ?? null,
                'external_link_label' => $data['external_link_label'] ?? null,
                'contact_person_id' => $data['contact_person_id'] ?? null,
                'is_published' => $request->boolean('is_published'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.events.index')
                ->with('status', 'Acara gereja berhasil diperbarui.');
        });
    }

    public function destroy(Event $event, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($event, $images): RedirectResponse {
            $images->deleteManagedUpload($event->thumbnail_path);

            if (is_array($event->gallery_images)) {
                foreach ($event->gallery_images as $path) {
                    $images->deleteManagedUpload(is_string($path) ? $path : null);
                }
            }

            $event->delete();
            HomePageService::clearCache();

            return redirect()
                ->route('admin.events.index')
                ->with('status', 'Acara gereja berhasil dihapus.');
        });
    }

    private function resolveSlug(?string $providedSlug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($providedSlug !== null && trim($providedSlug) !== '' ? $providedSlug : $title);

        if ($base === '') {
            $base = 'acara-aocc';
        }

        $candidate = $base;
        $suffix = 2;

        while (Event::query()
            ->where('slug', $candidate)
            ->when($ignoreId !== null, static fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
}
