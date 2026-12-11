<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrudErrors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GrowthGroupRequest;
use App\Models\ContactPerson;
use App\Models\GrowthGroup;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GrowthGroupController extends Controller
{
    use HandlesAdminCrudErrors;

    public function index(): View
    {
        return view('admin.growth-groups.index', [
            'growthGroups' => GrowthGroup::query()
                ->with('contactPerson')
                ->orderBy('display_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.growth-groups.form', [
            'growthGroup' => new GrowthGroup(['is_active' => true, 'display_order' => 1]),
            'contacts' => ContactPerson::query()->active()->get(),
        ]);
    }

    public function store(GrowthGroupRequest $request, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($request, $images): RedirectResponse {
            $data = $request->validated();
            $photoPath = null;
            $initialPool = [];

            if ($request->hasFile('photo')) {
                $photoPath = $images->storeOptimizedUpload($request->file('photo'), 'growth-groups');
                $initialPool[] = $photoPath;
            }

            $gallery = $images->syncGallery(
                existingPaths: $initialPool,
                orderedExisting: $initialPool,
                removePaths: [],
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'growth-groups',
                hasOrderField: false
            );

            if ($photoPath === null && $gallery !== []) {
                $photoPath = $gallery[0];
            }

            GrowthGroup::create([
                'slug' => $this->resolveSlug($data['slug'] ?? null, $data['name']),
                'name' => $data['name'],
                'tagline' => $data['tagline'] ?? null,
                'schedule_label' => $data['schedule_label'] ?? null,
                'description' => $data['description'],
                'photo_path' => $photoPath,
                'gallery_images' => $gallery,
                'contact_person_id' => $data['contact_person_id'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'display_order' => (int) $data['display_order'],
                'is_active' => $request->boolean('is_active'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.growth-groups.index')
                ->with('status', 'Kelompok komsel berhasil ditambahkan.');
        });
    }

    public function edit(GrowthGroup $growthGroup): View
    {
        return view('admin.growth-groups.form', [
            'growthGroup' => $growthGroup,
            'contacts' => ContactPerson::query()->active()->get(),
        ]);
    }

    public function update(
        GrowthGroupRequest $request,
        GrowthGroup $growthGroup,
        ImageStorageService $images
    ): RedirectResponse {
        return $this->runSafeAdminAction(function () use ($request, $growthGroup, $images): RedirectResponse {
            $data = $request->validated();
            $existingPool = array_values(array_unique(array_filter(array_merge(
                $growthGroup->photo_path ? [$growthGroup->photo_path] : [],
                is_array($growthGroup->gallery_images) ? $growthGroup->gallery_images : []
            ))));

            $removePaths = (array) $request->input('gallery_remove', []);

            if ($request->boolean('remove_photo') && $growthGroup->photo_path) {
                $removePaths[] = $growthGroup->photo_path;
            }

            $gallery = $images->syncGallery(
                existingPaths: $existingPool,
                orderedExisting: (array) $request->input('gallery_order', []),
                removePaths: $removePaths,
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'growth-groups',
                hasOrderField: $request->boolean('gallery_order_submitted')
            );

            $photoPath = $growthGroup->photo_path;
            $selectedPhoto = trim((string) $request->input('selected_photo', ''));

            if ($selectedPhoto !== '' && in_array($selectedPhoto, $gallery, true)) {
                $photoPath = $selectedPhoto;
            }

            if ($request->hasFile('photo')) {
                $previousPhoto = $growthGroup->photo_path;
                $images->deleteManagedUpload($previousPhoto);
                $photoPath = $images->storeOptimizedUpload($request->file('photo'), 'growth-groups');
                $filteredGallery = array_values(array_filter(
                    $gallery,
                    static fn (string $item): bool => $item !== $previousPhoto
                ));
                $gallery = array_values(array_unique(array_merge([$photoPath], $filteredGallery)));
            } elseif ($photoPath !== null && ! in_array($photoPath, $gallery, true)) {
                $photoPath = $gallery[0] ?? null;
            }

            $growthGroup->update([
                'slug' => $this->resolveSlug($data['slug'] ?? $growthGroup->slug, $data['name'], $growthGroup->id),
                'name' => $data['name'],
                'tagline' => $data['tagline'] ?? null,
                'schedule_label' => $data['schedule_label'] ?? null,
                'description' => $data['description'],
                'photo_path' => $photoPath,
                'gallery_images' => $gallery,
                'contact_person_id' => $data['contact_person_id'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'display_order' => (int) $data['display_order'],
                'is_active' => $request->boolean('is_active'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.growth-groups.index')
                ->with('status', 'Kelompok komsel berhasil diperbarui.');
        });
    }

    public function destroy(GrowthGroup $growthGroup, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($growthGroup, $images): RedirectResponse {
            $images->deleteManagedUpload($growthGroup->photo_path);

            if (is_array($growthGroup->gallery_images)) {
                foreach ($growthGroup->gallery_images as $path) {
                    $images->deleteManagedUpload(is_string($path) ? $path : null);
                }
            }

            $growthGroup->delete();
            HomePageService::clearCache();

            return redirect()
                ->route('admin.growth-groups.index')
                ->with('status', 'Kelompok komsel berhasil dihapus.');
        });
    }

    private function resolveSlug(?string $providedSlug, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($providedSlug !== null && trim($providedSlug) !== '' ? $providedSlug : $name);

        if ($base === '') {
            $base = 'komsel';
        }

        $candidate = $base;
        $suffix = 2;

        while (GrowthGroup::query()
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
