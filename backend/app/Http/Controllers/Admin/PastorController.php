<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PastorRequest;
use App\Models\Pastor;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PastorController extends Controller
{
    public function index(): View
    {
        return view('admin.pastors.index', [
            'pastors' => Pastor::query()->orderBy('display_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pastors.form', [
            'pastor' => new Pastor(['is_active' => true, 'display_order' => 1]),
        ]);
    }

    public function store(PastorRequest $request, ImageStorageService $images): RedirectResponse
    {
        $data = $request->validated();
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $images->storeOptimizedUpload($request->file('photo'), 'pastors');
        }

        Pastor::create([
            'name' => $data['name'],
            'role_title' => $data['role_title'],
            'bio' => $data['bio'] ?? null,
            'photo_path' => $photoPath,
            'photo_alt' => $data['photo_alt'] ?? null,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.pastors.index')
            ->with('status', 'Data gembala berhasil ditambahkan.');
    }

    public function edit(Pastor $pastor): View
    {
        return view('admin.pastors.form', [
            'pastor' => $pastor,
        ]);
    }

    public function update(PastorRequest $request, Pastor $pastor, ImageStorageService $images): RedirectResponse
    {
        $data = $request->validated();
        $photoPath = $pastor->photo_path;

        if ($request->hasFile('photo')) {
            $images->deleteManagedUpload($pastor->photo_path);
            $photoPath = $images->storeOptimizedUpload($request->file('photo'), 'pastors');
        }

        $pastor->update([
            'name' => $data['name'],
            'role_title' => $data['role_title'],
            'bio' => $data['bio'] ?? null,
            'photo_path' => $photoPath,
            'photo_alt' => $data['photo_alt'] ?? null,
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.pastors.index')
            ->with('status', 'Data gembala berhasil diperbarui.');
    }

    public function destroy(Pastor $pastor, ImageStorageService $images): RedirectResponse
    {
        $images->deleteManagedUpload($pastor->photo_path);
        $pastor->delete();
        HomePageService::clearCache();

        return redirect()
            ->route('admin.pastors.index')
            ->with('status', 'Data gembala berhasil dihapus.');
    }
}
