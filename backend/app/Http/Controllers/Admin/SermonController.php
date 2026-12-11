<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesAdminCrudErrors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SermonRequest;
use App\Models\Sermon;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use App\Services\YouTubeUrlService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SermonController extends Controller
{
    use HandlesAdminCrudErrors;

    public function index(): View
    {
        return view('admin.sermons.index', [
            'sermons' => Sermon::query()->orderBy('display_order')->orderByDesc('sermon_date')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sermons.form', [
            'sermon' => new Sermon([
                'sermon_date' => now()->toDateString(),
                'sermon_time' => '09:00',
                'display_order' => 1,
                'is_published' => true,
            ]),
        ]);
    }

    public function store(
        SermonRequest $request,
        YouTubeUrlService $youtubeUrls,
        ImageStorageService $images
    ): RedirectResponse {
        return $this->runSafeAdminAction(function () use ($request, $youtubeUrls, $images): RedirectResponse {
            $data = $request->validated();
            $thumbnailPath = null;

            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $images->storeOptimizedUpload($request->file('thumbnail'), 'sermons');
            }

            Sermon::create([
                'title' => $data['title'],
                'speaker_name' => $data['speaker_name'],
                'sermon_date' => $data['sermon_date'],
                'sermon_time' => $data['sermon_time'] ?? null,
                'youtube_url' => $data['youtube_url'],
                'youtube_video_id' => $youtubeUrls->extractVideoId($data['youtube_url']),
                'thumbnail_path' => $thumbnailPath,
                'summary' => $data['summary'] ?? null,
                'display_order' => (int) $data['display_order'],
                'is_published' => $request->boolean('is_published'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.sermons.index')
                ->with('status', 'Khotbah berhasil ditambahkan.');
        });
    }

    public function edit(Sermon $sermon): View
    {
        return view('admin.sermons.form', [
            'sermon' => $sermon,
        ]);
    }

    public function update(
        SermonRequest $request,
        Sermon $sermon,
        YouTubeUrlService $youtubeUrls,
        ImageStorageService $images
    ): RedirectResponse {
        return $this->runSafeAdminAction(function () use ($request, $sermon, $youtubeUrls, $images): RedirectResponse {
            $data = $request->validated();
            $thumbnailPath = $sermon->thumbnail_path;

            if ($request->boolean('remove_thumbnail') && ! $request->hasFile('thumbnail')) {
                $images->deleteManagedUpload($sermon->thumbnail_path);
                $thumbnailPath = null;
            }

            if ($request->hasFile('thumbnail')) {
                $images->deleteManagedUpload($sermon->thumbnail_path);
                $thumbnailPath = $images->storeOptimizedUpload($request->file('thumbnail'), 'sermons');
            }

            $sermon->update([
                'title' => $data['title'],
                'speaker_name' => $data['speaker_name'],
                'sermon_date' => $data['sermon_date'],
                'sermon_time' => $data['sermon_time'] ?? null,
                'youtube_url' => $data['youtube_url'],
                'youtube_video_id' => $youtubeUrls->extractVideoId($data['youtube_url']),
                'thumbnail_path' => $thumbnailPath,
                'summary' => $data['summary'] ?? null,
                'display_order' => (int) $data['display_order'],
                'is_published' => $request->boolean('is_published'),
            ]);

            HomePageService::clearCache();

            return redirect()
                ->route('admin.sermons.index')
                ->with('status', 'Khotbah berhasil diperbarui.');
        });
    }

    public function destroy(Sermon $sermon, ImageStorageService $images): RedirectResponse
    {
        return $this->runSafeAdminAction(function () use ($sermon, $images): RedirectResponse {
            $images->deleteManagedUpload($sermon->thumbnail_path);
            $sermon->delete();
            HomePageService::clearCache();

            return redirect()
                ->route('admin.sermons.index')
                ->with('status', 'Khotbah berhasil dihapus.');
        });
    }
}
