<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WorshipCategoryRequest;
use App\Models\WorshipCategory;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WorshipCategoryController extends Controller
{
    public function index(): View
    {
        $categories = WorshipCategory::query()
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
        ]);
    }

    public function store(WorshipCategoryRequest $request, ImageStorageService $images): RedirectResponse
    {
        $data = $request->validated();
        $heroPath = null;

        if ($request->hasFile('hero_image')) {
            $heroPath = $images->storeOptimizedUpload($request->file('hero_image'), 'worship');
        }

        WorshipCategory::create([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'] ?? null,
            'schedule_label' => $data['schedule_label'] ?? null,
            'hero_image_path' => $heroPath,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.worship-categories.index')
            ->with('status', 'Kategori ibadah berhasil ditambahkan.');
    }

    public function edit(WorshipCategory $worshipCategory): View
    {
        return view('admin.worship-categories.form', [
            'category' => $worshipCategory,
        ]);
    }

    public function update(
        WorshipCategoryRequest $request,
        WorshipCategory $worshipCategory,
        ImageStorageService $images
    ): RedirectResponse {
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

        $worshipCategory->update([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'] ?? null,
            'schedule_label' => $data['schedule_label'] ?? null,
            'hero_image_path' => $heroPath,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.worship-categories.index')
            ->with('status', 'Kategori ibadah berhasil diperbarui.');
    }

    public function destroy(WorshipCategory $worshipCategory, ImageStorageService $images): RedirectResponse
    {
        $images->deleteManagedUpload($worshipCategory->hero_image_path);
        $worshipCategory->delete();
        HomePageService::clearCache();

        return redirect()
            ->route('admin.worship-categories.index')
            ->with('status', 'Kategori ibadah berhasil dihapus.');
    }
}
