<?php

namespace App\Http\Controllers\Admin;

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
        $data = $request->validated();
        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $images->storeOptimizedUpload($request->file('thumbnail'), 'events');
        }

        Event::create([
            'title' => $data['title'],
            'slug' => $this->resolveSlug($data['slug'] ?? null, $data['title']),
            'thumbnail_path' => $thumbnailPath,
            'thumbnail_alt' => $data['thumbnail_alt'] ?? $data['title'],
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
        $data = $request->validated();
        $thumbnailPath = $event->thumbnail_path;

        if ($request->hasFile('thumbnail')) {
            $images->deleteManagedUpload($event->thumbnail_path);
            $thumbnailPath = $images->storeOptimizedUpload($request->file('thumbnail'), 'events');
        }

        $event->update([
            'title' => $data['title'],
            'slug' => $this->resolveSlug($data['slug'] ?? null, $data['title'], $event->id),
            'thumbnail_path' => $thumbnailPath,
            'thumbnail_alt' => $data['thumbnail_alt'] ?? $data['title'],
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
    }

    public function destroy(Event $event, ImageStorageService $images): RedirectResponse
    {
        $images->deleteManagedUpload($event->thumbnail_path);
        $event->delete();
        HomePageService::clearCache();

        return redirect()
            ->route('admin.events.index')
            ->with('status', 'Acara gereja berhasil dihapus.');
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
