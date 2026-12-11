<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SiteContentType;
use App\Http\Controllers\Admin\Concerns\HandlesAdminCrudErrors;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteContentRequest;
use App\Models\SiteContent;
use App\Services\HomePageService;
use App\Services\ImageStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    use HandlesAdminCrudErrors;

    /**
     * @var array<string, string>
     */
    private const SECTION_LABELS = [
        'identity' => 'Identitas & Kontak Gereja',
        'welcome' => 'Hero / Halaman Pembuka',
        'about' => 'Tentang Kami, Visi Misi & Prinsip Pelayanan',
        'artikel' => 'Artikel & Informasi AOCC',
    ];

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
            'sectionLabels' => self::SECTION_LABELS,
        ]);
    }

    public function edit(SiteContent $siteContent): View
    {
        return view('admin.site-contents.edit', [
            'siteContent' => $siteContent,
            'listRows' => $siteContent->content_type === SiteContentType::List
                ? $siteContent->toKeyTextRows()
                : [],
        ]);
    }

    public function update(
        SiteContentRequest $request,
        SiteContent $siteContent,
        ImageStorageService $images
    ): RedirectResponse {
        return $this->runSafeAdminAction(function () use ($request, $siteContent, $images): RedirectResponse {
            $data = $request->validated();
            $contentValue = (string) ($data['content_value'] ?? '');

            if ($siteContent->content_type === SiteContentType::List && is_array($data['items'] ?? null)) {
                $rows = [];

                foreach ($data['items'] as $row) {
                    $label = trim((string) ($row['label'] ?? ''));
                    $text = trim((string) ($row['text'] ?? ''));

                    if ($label !== '' || $text !== '') {
                        $rows[] = [
                            'label' => $label,
                            'text' => $text,
                        ];
                    }
                }

                $contentValue = (string) json_encode($rows, JSON_UNESCAPED_UNICODE);
            } elseif ($request->hasFile('image')) {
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
        });
    }
}
