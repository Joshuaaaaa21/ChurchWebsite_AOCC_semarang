<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SocialPlatform;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SocialLinkRequest;
use App\Models\SocialLink;
use App\Services\HomePageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.social-links.index', [
            'socialLinks' => SocialLink::query()->orderBy('display_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.social-links.form', [
            'socialLink' => new SocialLink([
                'platform' => SocialPlatform::Instagram,
                'display_order' => 1,
                'is_active' => true,
            ]),
            'platforms' => SocialPlatform::cases(),
        ]);
    }

    public function store(SocialLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();

        SocialLink::create([
            'platform' => $data['platform'],
            'label' => $data['label'],
            'handle' => $data['handle'] ?? null,
            'url' => $data['url'],
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', 'Tautan media sosial berhasil ditambahkan.');
    }

    public function edit(SocialLink $socialLink): View
    {
        return view('admin.social-links.form', [
            'socialLink' => $socialLink,
            'platforms' => SocialPlatform::cases(),
        ]);
    }

    public function update(SocialLinkRequest $request, SocialLink $socialLink): RedirectResponse
    {
        $data = $request->validated();

        $socialLink->update([
            'platform' => $data['platform'],
            'label' => $data['label'],
            'handle' => $data['handle'] ?? null,
            'url' => $data['url'],
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', 'Tautan media sosial berhasil diperbarui.');
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();
        HomePageService::clearCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('status', 'Tautan media sosial berhasil dihapus.');
    }
}
