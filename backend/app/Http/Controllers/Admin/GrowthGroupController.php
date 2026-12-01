<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GrowthGroupRequest;
use App\Models\GrowthGroup;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GrowthGroupController extends Controller
{
    public function index(): View
    {
        return view('admin.growth-groups.index', [
            'growthGroups' => GrowthGroup::query()->orderBy('display_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.growth-groups.form', [
            'growthGroup' => new GrowthGroup(['is_active' => true, 'display_order' => 1]),
        ]);
    }

    public function store(GrowthGroupRequest $request, ImageStorageService $images): RedirectResponse
    {
        $data = $request->validated();
        $photoPath = null;
        $gallery = [];

        if ($request->hasFile('photo')) {
            $photoPath = $images->storeOptimizedUpload($request->file('photo'), 'growth-groups');
            $gallery = [$photoPath];
        }

        GrowthGroup::create([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'tagline' => $data['tagline'] ?? null,
            'schedule_label' => $data['schedule_label'] ?? null,
            'description' => $data['description'],
            'photo_path' => $photoPath,
            'gallery_images' => $gallery,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.growth-groups.index')
            ->with('status', 'Kelompok komsel berhasil ditambahkan.');
    }

    public function edit(GrowthGroup $growthGroup): View
    {
        return view('admin.growth-groups.form', [
            'growthGroup' => $growthGroup,
        ]);
    }

    public function update(
        GrowthGroupRequest $request,
        GrowthGroup $growthGroup,
        ImageStorageService $images
    ): RedirectResponse {
        $data = $request->validated();
        $photoPath = $growthGroup->photo_path;
        $gallery = is_array($growthGroup->gallery_images) ? $growthGroup->gallery_images : [];

        if ($request->hasFile('photo')) {
            $previousPhoto = $growthGroup->photo_path;
            $images->deleteManagedUpload($previousPhoto);
            $photoPath = $images->storeOptimizedUpload($request->file('photo'), 'growth-groups');
            $filteredGallery = array_values(array_filter(
                $gallery,
                static fn (mixed $item): bool => is_string($item) && $item !== $previousPhoto
            ));
            $gallery = array_values(array_unique(array_merge([$photoPath], $filteredGallery)));
        }

        $growthGroup->update([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'tagline' => $data['tagline'] ?? null,
            'schedule_label' => $data['schedule_label'] ?? null,
            'description' => $data['description'],
            'photo_path' => $photoPath,
            'gallery_images' => $gallery,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.growth-groups.index')
            ->with('status', 'Kelompok komsel berhasil diperbarui.');
    }

    public function destroy(GrowthGroup $growthGroup, ImageStorageService $images): RedirectResponse
    {
        $images->deleteManagedUpload($growthGroup->photo_path);
        $growthGroup->delete();
        HomePageService::clearCache();

        return redirect()
            ->route('admin.growth-groups.index')
            ->with('status', 'Kelompok komsel berhasil dihapus.');
    }
}
