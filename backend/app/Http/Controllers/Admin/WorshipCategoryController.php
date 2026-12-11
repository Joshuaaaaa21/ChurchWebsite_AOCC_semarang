<?php

namespace App\Http\Controllers\Admin;

use App\Enums\WorshipSectionType;
use App\Http\Controllers\Admin\Concerns\HandlesAdminCrudErrors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WorshipCategoryRequest;
use App\Models\ContactPerson;
use App\Models\WorshipCategory;
use App\Models\WorshipContent;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class WorshipCategoryController extends Controller
{
    use HandlesAdminCrudErrors;

    public function index(): View
    {
        $categories = WorshipCategory::query()
            ->with(['contactPerson', 'contents'])
            ->withCount('contents')
            ->orderBy('display_order')
            ->orderBy('id')
            ->get();

        return view('admin.worship-categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.worship-categories.form', [
            'category' => new WorshipCategory(['is_active' => true, 'display_order' => 1]),
            'contacts' => ContactPerson::query()->active()->get(),
            'scheduleRows' => [
                ['id' => null, 'title' => '', 'day' => 'Minggu', 'time' => '09:00', 'room' => 'Ruang Ibadah'],
            ],
        ]);
    }

    public function store(WorshipCategoryRequest $request, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($request, $images): RedirectResponse {
            $data = $request->validated();
            $heroPath = null;

            if ($request->hasFile('hero_image')) {
                $heroPath = $images->storeOptimizedUpload($request->file('hero_image'), 'worship');
            }

            $gallery = $images->syncGallery(
                existingPaths: [],
                orderedExisting: [],
                removePaths: [],
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'worship/gallery',
                hasOrderField: false
            );

            $category = WorshipCategory::create([
                'slug' => $this->resolveSlug($data['slug'] ?? null, $data['name']),
                'name' => $data['name'],
                'tagline' => $data['tagline'] ?? null,
                'description' => $data['description'] ?? null,
                'schedule_label' => $data['schedule_label'] ?? null,
                'hero_image_path' => $heroPath,
                'gallery_images' => $gallery,
                'contact_person_id' => $data['contact_person_id'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'display_order' => (int) $data['display_order'],
                'is_active' => $request->boolean('is_active'),
            ]);

            if (is_array($data['sessions'] ?? null)) {
                $this->syncScheduleSessions($category, $data['sessions']);
            }

            HomePageService::clearCache();

            return redirect()
                ->route('admin.worship-categories.index')
                ->with('status', 'Ibadah & jadwal berhasil ditambahkan.');
        });
    }

    public function edit(WorshipCategory $worshipCategory): View
    {
        $worshipCategory->load('contents');
        $scheduleRows = $worshipCategory->contents
            ->where('section_type', WorshipSectionType::Schedule)
            ->values()
            ->map(static function (WorshipContent $item): array {
                $parts = array_map('trim', explode('·', (string) $item->subtitle));

                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'day' => $parts[0] ?? 'Minggu',
                    'time' => $parts[1] ?? '',
                    'room' => (string) ($item->body ?? ''),
                ];
            })
            ->all();

        if ($scheduleRows === []) {
            $scheduleRows = [
                ['id' => null, 'title' => '', 'day' => 'Minggu', 'time' => '09:00', 'room' => 'Ruang Ibadah'],
            ];
        }

        return view('admin.worship-categories.form', [
            'category' => $worshipCategory,
            'contacts' => ContactPerson::query()->active()->get(),
            'scheduleRows' => $scheduleRows,
        ]);
    }

    public function update(
        WorshipCategoryRequest $request,
        WorshipCategory $worshipCategory,
        ImageStorageService $images
    ): RedirectResponse {
        return $this->runSafeAdminAction(function () use ($request, $worshipCategory, $images): RedirectResponse {
            $data = $request->validated();
            $heroPath = $worshipCategory->hero_image_path;

            if ($request->boolean('remove_hero_image') && ! $request->hasFile('hero_image')) {
                $images->deleteManagedUpload($worshipCategory->hero_image_path);
                $heroPath = null;
            }

            if ($request->hasFile('hero_image')) {
                $images->deleteManagedUpload($worshipCategory->hero_image_path);
                $heroPath = $images->storeOptimizedUpload($request->file('hero_image'), 'worship');
            }

            $gallery = $images->syncGallery(
                existingPaths: is_array($worshipCategory->gallery_images) ? $worshipCategory->gallery_images : [],
                orderedExisting: (array) $request->input('gallery_order', []),
                removePaths: (array) $request->input('gallery_remove', []),
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'worship/gallery',
                hasOrderField: $request->boolean('gallery_order_submitted')
            );

            $selectedHero = trim((string) $request->input('selected_hero_image', ''));

            if (! $request->hasFile('hero_image') && ! $request->boolean('remove_hero_image') && $selectedHero !== '' && in_array($selectedHero, $gallery, true)) {
                $heroPath = $selectedHero;
            } elseif ($heroPath !== null && in_array($heroPath, (array) $request->input('gallery_remove', []), true)) {
                $heroPath = $gallery[0] ?? null;
            }

            $worshipCategory->update([
                'slug' => $this->resolveSlug($data['slug'] ?? $worshipCategory->slug, $data['name'], $worshipCategory->id),
                'name' => $data['name'],
                'tagline' => $data['tagline'] ?? null,
                'description' => $data['description'] ?? null,
                'schedule_label' => $data['schedule_label'] ?? null,
                'hero_image_path' => $heroPath,
                'gallery_images' => $gallery,
                'contact_person_id' => $data['contact_person_id'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'display_order' => (int) $data['display_order'],
                'is_active' => $request->boolean('is_active'),
            ]);

            if ($request->boolean('sessions_submitted')) {
                $this->syncScheduleSessions($worshipCategory, is_array($data['sessions'] ?? null) ? $data['sessions'] : []);
            }

            HomePageService::clearCache();

            return redirect()
                ->route('admin.worship-categories.index')
                ->with('status', 'Ibadah & jadwal berhasil diperbarui.');
        });
    }

    public function destroy(WorshipCategory $worshipCategory, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($worshipCategory, $images): RedirectResponse {
            $images->deleteManagedUpload($worshipCategory->hero_image_path);

            if (is_array($worshipCategory->gallery_images)) {
                foreach ($worshipCategory->gallery_images as $path) {
                    $images->deleteManagedUpload(is_string($path) ? $path : null);
                }
            }

            $worshipCategory->delete();
            HomePageService::clearCache();

            return redirect()
                ->route('admin.worship-categories.index')
                ->with('status', 'Kategori ibadah berhasil dihapus.');
        });
    }

    /**
     * @param  array<int, array<string, mixed>>  $sessions
     */
    private function syncScheduleSessions(WorshipCategory $category, array $sessions): void
    {
        $existingIds = $category->contents()
            ->where('section_type', WorshipSectionType::Schedule)
            ->pluck('id')
            ->all();

        $keptIds = [];
        $summaryParts = [];

        foreach (array_values($sessions) as $index => $row) {
            $title = trim((string) ($row['title'] ?? ''));
            $day = trim((string) ($row['day'] ?? ''));
            $time = trim((string) ($row['time'] ?? ''));
            $room = trim((string) ($row['room'] ?? ''));

            if ($title === '' && $day === '' && $time === '' && $room === '') {
                continue;
            }

            $subtitle = implode(' · ', array_values(array_filter([$day, $time])));
            $payload = [
                'worship_category_id' => $category->id,
                'section_type' => WorshipSectionType::Schedule,
                'title' => $title !== '' ? $title : 'Sesi '.$category->name,
                'subtitle' => $subtitle !== '' ? $subtitle : null,
                'body' => $room !== '' ? $room : '-',
                'display_order' => $index + 1,
                'is_active' => true,
            ];

            $rowId = isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null;

            if ($rowId !== null && in_array($rowId, $existingIds, true)) {
                WorshipContent::query()->where('id', $rowId)->update($payload);
                $keptIds[] = $rowId;
            } else {
                $created = WorshipContent::create($payload);
                $keptIds[] = $created->id;
            }

            if ($index === 0) {
                $summaryParts = array_values(array_filter([$day, $time, $room]));
            }
        }

        $toDelete = array_diff($existingIds, $keptIds);

        if ($toDelete !== []) {
            WorshipContent::query()->whereIn('id', $toDelete)->delete();
        }

        if ($summaryParts !== [] && trim((string) $category->schedule_label) === '') {
            $category->update(['schedule_label' => implode(' · ', $summaryParts)]);
        }
    }

    private function resolveSlug(?string $providedSlug, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($providedSlug !== null && trim($providedSlug) !== '' ? $providedSlug : $name);

        if ($base === '') {
            $base = 'ibadah';
        }

        $candidate = $base;
        $suffix = 2;

        while (WorshipCategory::query()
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
