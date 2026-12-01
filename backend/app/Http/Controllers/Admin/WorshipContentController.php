<?php

namespace App\Http\Controllers\Admin;

use App\Enums\WorshipSectionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WorshipContentRequest;
use App\Models\WorshipCategory;
use App\Models\WorshipContent;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorshipContentController extends Controller
{
    public function index(Request $request): View
    {
        $categoryId = $request->integer('category_id');

        $query = WorshipContent::query()
            ->with('category')
            ->orderBy('worship_category_id')
            ->orderBy('display_order')
            ->orderBy('id');

        if ($categoryId > 0) {
            $query->where('worship_category_id', $categoryId);
        }

        return view('admin.worship-contents.index', [
            'contents' => $query->get(),
            'categories' => WorshipCategory::query()->orderBy('display_order')->get(),
            'selectedCategoryId' => $categoryId > 0 ? $categoryId : null,
        ]);
    }

    public function create(): View
    {
        return view('admin.worship-contents.form', [
            'content' => new WorshipContent([
                'section_type' => WorshipSectionType::Schedule,
                'display_order' => 1,
                'is_active' => true,
            ]),
            'categories' => WorshipCategory::query()->orderBy('display_order')->get(),
            'sectionTypes' => WorshipSectionType::cases(),
        ]);
    }

    public function store(WorshipContentRequest $request, ImageStorageService $images): RedirectResponse
    {
        $data = $request->validated();
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $images->storeOptimizedUpload($request->file('image'), 'worship-contents');
        }

        WorshipContent::create([
            'worship_category_id' => (int) $data['worship_category_id'],
            'section_type' => $data['section_type'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'body' => $data['body'] ?? null,
            'media_url' => $data['media_url'] ?? null,
            'image_path' => $imagePath,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.worship-contents.index')
            ->with('status', 'Sesi / konten ibadah berhasil ditambahkan.');
    }

    public function edit(WorshipContent $worshipContent): View
    {
        return view('admin.worship-contents.form', [
            'content' => $worshipContent,
            'categories' => WorshipCategory::query()->orderBy('display_order')->get(),
            'sectionTypes' => WorshipSectionType::cases(),
        ]);
    }

    public function update(
        WorshipContentRequest $request,
        WorshipContent $worshipContent,
        ImageStorageService $images
    ): RedirectResponse {
        $data = $request->validated();
        $imagePath = $worshipContent->image_path;

        if ($request->hasFile('image')) {
            $images->deleteManagedUpload($worshipContent->image_path);
            $imagePath = $images->storeOptimizedUpload($request->file('image'), 'worship-contents');
        }

        $worshipContent->update([
            'worship_category_id' => (int) $data['worship_category_id'],
            'section_type' => $data['section_type'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'body' => $data['body'] ?? null,
            'media_url' => $data['media_url'] ?? null,
            'image_path' => $imagePath,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.worship-contents.index')
            ->with('status', 'Sesi / konten ibadah berhasil diperbarui.');
    }

    public function destroy(WorshipContent $worshipContent, ImageStorageService $images): RedirectResponse
    {
        $images->deleteManagedUpload($worshipContent->image_path);
        $worshipContent->delete();
        HomePageService::clearCache();

        return redirect()
            ->route('admin.worship-contents.index')
            ->with('status', 'Sesi / konten ibadah berhasil dihapus.');
    }
}
