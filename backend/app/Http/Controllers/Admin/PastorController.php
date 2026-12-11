<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrudErrors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PastorRequest;
use App\Models\Pastor;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PastorController extends Controller
{
    use HandlesAdminCrudErrors;

    public function index(): View
    {
        return view('admin.pastors.index', [
            'pastors' => Pastor::query()->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pastors.form', [
            'pastor' => new Pastor([
                'is_active' => true,
                'use_photo' => true,
                'display_order' => 1,
            ]),
        ]);
    }

    public function store(PastorRequest $request, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($request, $images): RedirectResponse {
            $data = $request->validated();
            $photoPath = null;
            $gallery = [];

            if ($request->hasFile('photo')) {
                $photoPath = $images->storeOptimizedUpload($request->file('photo'), 'pastors');
                $gallery[] = $photoPath;
            }

            $uploadedGallery = $images->syncGallery(
                existingPaths: $gallery,
                orderedExisting: $gallery,
                removePaths: [],
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'pastors',
                hasOrderField: false
            );

            if ($photoPath === null && $uploadedGallery !== []) {
                $photoPath = $uploadedGallery[0];
            }

            Pastor::create([
                'name' => $data['name'],
                'role_title' => $data['role_title'],
                'bio' => $data['bio'] ?? null,
                'photo_path' => $photoPath,
                'photo_alt' => $data['photo_alt'] ?? ('Gembala AOCC Semarang — '.$data['name']),
                'gallery_photos' => $uploadedGallery,
                'use_photo' => $request->boolean('use_photo', true),
                'display_order' => (int) ($data['display_order'] ?? 1),
                'is_active' => $request->boolean('is_active'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.pastors.index')
                ->with('status', 'Data gembala berhasil ditambahkan.');
        });
    }

    public function edit(Pastor $pastor): View
    {
        return view('admin.pastors.form', [
            'pastor' => $pastor,
        ]);
    }

    public function update(PastorRequest $request, Pastor $pastor, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($request, $pastor, $images): RedirectResponse {
            $data = $request->validated();
            $existingPool = array_values(array_unique(array_filter(array_merge(
                $pastor->photo_path ? [$pastor->photo_path] : [],
                is_array($pastor->gallery_photos) ? $pastor->gallery_photos : []
            ))));

            $gallery = $images->syncGallery(
                existingPaths: $existingPool,
                orderedExisting: (array) $request->input('gallery_order', []),
                removePaths: (array) $request->input('gallery_remove', []),
                uploadedFiles: $request->file('gallery_files', []),
                directory: 'pastors',
                hasOrderField: $request->boolean('gallery_order_submitted')
            );

            $photoPath = $pastor->photo_path;
            $selectedPhoto = trim((string) $request->input('selected_photo', ''));

            if ($selectedPhoto !== '' && in_array($selectedPhoto, $gallery, true)) {
                $photoPath = $selectedPhoto;
            }

            if ($request->hasFile('photo')) {
                $uploadedPrimary = $images->storeOptimizedUpload($request->file('photo'), 'pastors');
                $photoPath = $uploadedPrimary;
                $gallery = array_values(array_unique(array_merge([$uploadedPrimary], $gallery)));
            }

            if ($photoPath !== null && ! in_array($photoPath, $gallery, true)) {
                $photoPath = $gallery[0] ?? null;
            }

            $pastor->update([
                'name' => $data['name'],
                'role_title' => $data['role_title'],
                'bio' => $data['bio'] ?? null,
                'photo_path' => $photoPath,
                'photo_alt' => $data['photo_alt'] ?? ('Gembala AOCC Semarang — '.$data['name']),
                'gallery_photos' => $gallery,
                'use_photo' => $request->boolean('use_photo', true),
                'display_order' => (int) ($data['display_order'] ?? $pastor->display_order ?? 1),
                'is_active' => $request->boolean('is_active'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.pastors.index')
                ->with('status', 'Data gembala berhasil diperbarui.');
        });
    }

    public function destroy(Pastor $pastor, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($pastor, $images): RedirectResponse {
            $images->deleteManagedUpload($pastor->photo_path);

            if (is_array($pastor->gallery_photos)) {
                foreach ($pastor->gallery_photos as $path) {
                    $images->deleteManagedUpload(is_string($path) ? $path : null);
                }
            }

            $pastor->delete();
            HomePageService::clearCache();

            return redirect()
                ->route('admin.pastors.index')
                ->with('status', 'Data gembala berhasil dihapus.');
        });
    }
}
