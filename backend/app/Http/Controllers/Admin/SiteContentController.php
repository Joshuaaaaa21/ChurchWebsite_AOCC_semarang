<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SiteContentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteContentRequest;
use App\Models\SiteContent;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    public function index(): View
    {
        $contents = SiteContent::query()
            ->orderBy('section')
            ->orderBy('display_order')
            ->orderBy('id')
            ->get()
            ->groupBy('section');

        return view('admin.site-contents.index', [
            'groupedContents' => $contents,
        ]);
    }

    public function edit(SiteContent $siteContent): View
    {
        return view('admin.site-contents.edit', [
            'siteContent' => $siteContent,
        ]);
    }

    public function update(
        SiteContentRequest $request,
        SiteContent $siteContent,
        ImageStorageService $images
    ): RedirectResponse {
        $data = $request->validated();
        $contentValue = (string) ($data['content_value'] ?? '');

        if ($request->hasFile('image')) {
            $images->deleteManagedUpload($siteContent->content_value);
            $contentValue = $images->storeOptimizedUpload($request->file('image'), 'site-contents');
        } elseif ($siteContent->content_type === SiteContentType::Image && $contentValue === '') {
            $contentValue = (string) $siteContent->content_value;
        }

        $siteContent->update([
            'label' => $data['label'],
            'content_value' => $contentValue,
            'display_order' => (int) ($data['display_order'] ?? $siteContent->display_order),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.site-contents.index')
            ->with('status', "Konten '{$siteContent->label}' berhasil diperbarui.");
    }
}
