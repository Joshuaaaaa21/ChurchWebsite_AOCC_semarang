<?php

namespace App\Services;

use App\Enums\SocialPlatform;
use App\Enums\WorshipSectionType;
use App\Models\ContactPerson;
use App\Models\Event;
use App\Models\GrowthGroup;
use App\Models\Pastor;
use App\Models\Sermon;
use App\Models\SiteContent;
use App\Models\SocialLink;
use App\Models\WorshipCategory;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HomePageService
{
    public const CACHE_KEY = 'aocc:home_payload:v3';

    /**
     * @var array<int, string>
     */
    private const MONTHS_SHORT = [
        1 => 'JAN', 2 => 'FEB', 3 => 'MAR', 4 => 'APR', 5 => 'MEI', 6 => 'JUN',
        7 => 'JUL', 8 => 'AGU', 9 => 'SEP', 10 => 'OKT', 11 => 'NOV', 12 => 'DES',
    ];

    /**
     * @var array<int, string>
     */
    private const MONTHS_TITLE = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    /**
     * @var array<int, string>
     */
    private const MONTHS_FULL = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function __construct(
        private readonly YouTubeUrlService $youtubeUrls,
        private readonly RichTextFormatter $richText
    ) {}

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    public function getHomeData(): array
    {
        return Cache::remember(self::CACHE_KEY, 300, function (): array {
            /** @var Collection<string, SiteContent> $contents */
            $contents = SiteContent::query()
                ->orderBy('display_order')
                ->get()
                ->keyBy('content_key');

            $pastor = Pastor::query()->active()->first();
            $socialLinks = SocialLink::query()->active()->get();
            $contactPersons = ContactPerson::query()->active()->get();
            $worshipCategories = WorshipCategory::query()
                ->active()
                ->with(['activeContents', 'contactPerson'])
                ->get();
            $growthGroups = GrowthGroup::query()
                ->active()
                ->with('contactPerson')
                ->get();
            $sermons = Sermon::query()->published()->limit(100)->get();
            $events = Event::query()->published()->with('contactPerson')->limit(24)->get();

            $siteConfig = $this->buildSiteConfig(
                $contents,
                $pastor,
                $socialLinks,
                $contactPersons,
                $worshipCategories,
                $growthGroups,
                $sermons,
                $events
            );

            $prinsipRows = $contents->get('prinsip_rows')?->toKeyTextRows() ?? [];
            $gerakanRows = $contents->get('gerakan_rows')?->toKeyTextRows() ?? [];

            return [
                'siteConfig' => $siteConfig,
                'artikel' => [
                    'siteConfig' => $siteConfig,
                    'brandName' => $this->contentValue($contents, 'brand_name', 'AOCC Semarang'),
                    'brandFullName' => $this->contentValue($contents, 'brand_full_name', 'Alfa-Omega Community Church (GBT KAO Ngesrep)'),
                    'churchAddress' => $this->contentValue($contents, 'church_address', 'Jl. Prof. Soedarto Jl. Ngesrep Tim. No.50, Sumurboto, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50269'),
                    'churchMapsUrl' => $this->contentValue($contents, 'church_maps_url', 'https://www.google.com/maps/search/?api=1&query=GBT+KAO+Ngesrep+AOCC+Semarang'),
                    'churchPhone' => $this->contentValue($contents, 'church_whatsapp', '082226604645'),
                    'churchEmail' => $this->contentValue($contents, 'church_email', 'gbtngesrep@gmail.com'),
                    'informasiTitle' => $this->contentValue($contents, 'informasi_title', 'Informasi AOCC'),
                    'informasiIntro' => $this->contentValue($contents, 'informasi_intro', ''),
                    'informasiClosing' => $this->contentValue($contents, 'informasi_closing', ''),
                    'prinsipTitle' => $this->contentValue($contents, 'prinsip_title', 'Prinsip Pelayanan'),
                    'prinsipRows' => $prinsipRows,
                    'gerakanTitle' => $this->contentValue($contents, 'gerakan_title', 'Gereja Yang Digerakkan Dengan Tujuan'),
                    'gerakanRows' => $gerakanRows,
                ],
            ];
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function getArtikelData(): array
    {
        $home = $this->getHomeData();

        return $home['artikel'];
    }

    /**
     * @param  Collection<string, SiteContent>  $contents
     * @param  Collection<int, SocialLink>  $socialLinks
     * @param  Collection<int, ContactPerson>  $contactPersons
     * @param  Collection<int, WorshipCategory>  $worshipCategories
     * @param  Collection<int, GrowthGroup>  $growthGroups
     * @param  Collection<int, Sermon>  $sermons
     * @param  Collection<int, Event>  $events
     * @return array<string, mixed>
     */
    private function buildSiteConfig(
        Collection $contents,
        ?Pastor $pastor,
        Collection $socialLinks,
        Collection $contactPersons,
        Collection $worshipCategories,
        Collection $growthGroups,
        Collection $sermons,
        Collection $events
    ): array {
        $whatsappRaw = $this->contentValue($contents, 'church_whatsapp', '082226604645');
        $whatsappHref = $this->toWhatsappUrl($whatsappRaw);
        $youtubeChannel = $socialLinks->firstWhere('platform', SocialPlatform::Youtube)?->url
            ?? 'https://www.youtube.com/@AOCCSemarang';

        $servicesMap = [];

        foreach ($worshipCategories as $index => $category) {
            $schedules = $category->activeContents
                ->where('section_type', WorshipSectionType::Schedule)
                ->values();

            $firstSchedule = $schedules->first();
            $subtitleParts = array_map('trim', explode('·', (string) ($firstSchedule?->subtitle ?? '')));
            $day = $subtitleParts[0] ?? 'Minggu';
            $time = $subtitleParts[1] ?? '09.00';

            $galleryUrls = $category->galleryImageUrls();

            $servicesMap[$category->slug] = [
                'index' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'title' => $category->name,
                'categoryUpper' => Str::upper($category->name),
                'ageLabel' => (string) ($category->tagline ?? ''),
                'description' => (string) ($category->description ?? ''),
                'heroImage' => $category->heroImageUrl(),
                'gallery' => array_map(static fn (string $url): array => [
                    'src' => $url,
                    'alt' => 'Kegiatan '.$category->name.' AOCC Semarang',
                ], $galleryUrls),
                'whatsappUrl' => $category->resolvedWhatsappUrl() ?? $whatsappHref,
                'whatsappNumber' => $category->resolvedWhatsappNumber() ?? $whatsappRaw,
                'day' => $day,
                'time' => $time,
                'location' => (string) ($firstSchedule?->body ?: '-'),
                'sessions' => $schedules->map(static function ($item): array {
                    $parts = array_map('trim', explode('·', (string) $item->subtitle));

                    return [
                        'name' => $item->title,
                        'day' => $parts[0] ?? 'Minggu',
                        'time' => $parts[1] ?? '-',
                        'room' => $item->body ?: 'Ruang Ibadah',
                        'image' => $item->imageUrl(),
                    ];
                })->all(),
            ];
        }

        $prinsipRows = $contents->get('prinsip_rows')?->toKeyTextRows() ?? [];
        $gerakanRows = $contents->get('gerakan_rows')?->toKeyTextRows() ?? [];

        $mappedSocial = $socialLinks->map(static function (SocialLink $link): array {
            $isYoutube = $link->platform === SocialPlatform::Youtube;

            return [
                'platform' => $link->platform->value,
                'iconSrc' => $isYoutube ? '/assets/icons/youtube.svg' : '/assets/icons/instagram.png',
                'label' => $link->label,
                'url' => $link->url,
            ];
        })->values()->all();

        return [
            'brand' => [
                'name' => $this->contentValue($contents, 'brand_name', 'AOCC Semarang'),
                'fullName' => $this->contentValue($contents, 'brand_full_name', 'GBT KAO Ngesrep (AOCC Semarang)'),
                'logo' => '/assets/images/brand/aocc-logo-raw.png',
                'copyright' => '© '.now()->year.' '.$this->contentValue($contents, 'brand_name', 'AOCC Semarang'),
            ],
            'churchLocation' => [
                'title' => $this->contentValue($contents, 'brand_full_name', 'GBT KAO Ngesrep (AOCC Semarang)'),
                'address' => $this->contentValue($contents, 'church_address', 'Jl. Prof. Soedarto Jl. Ngesrep Tim. No.50, Sumurboto, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50269'),
                'city' => 'Semarang, Jawa Tengah',
                'mapsUrl' => $this->contentValue($contents, 'church_maps_url', 'https://www.google.com/maps/search/?api=1&query=GBT+KAO+Ngesrep+AOCC+Semarang'),
            ],
            'hero' => [
                'scriptTitle' => $this->contentValue($contents, 'hero_script_title', 'Welcome Home'),
                'subtitle' => $this->contentValue($contents, 'hero_subtitle', 'Sebuah rumah untuk bertumbuh bersama. Kami menantikan Anda dan keluarga di setiap ibadah.'),
                'ctaLabel' => $this->contentValue($contents, 'hero_cta_label', 'Daftar Sebagai Anggota'),
                'ctaHref' => '#pendaftaran',
                'backgroundImage' => $this->resolveContentMedia($contents->get('hero_background_image'), 'assets/images/hero/hero-worship-bg.png'),
                'fallbackImage' => '/assets/images/hero/hero-placeholder.svg',
                'backgroundAlt' => 'Suasana ibadah penyembahan di AOCC Semarang',
            ],
            'about' => [
                'lead' => $this->contentValue($contents, 'about_lead', ''),
                'vision' => $this->contentValue($contents, 'about_vision', ''),
                'mission' => $this->contentValue($contents, 'about_mission', ''),
                'pastor' => [
                    'caption' => 'Gembala : '.($pastor?->name ?? 'Pdt. Henoch Edi'),
                    'photo' => $pastor?->photoUrl() ?? '/assets/images/pastors/pdt-henoch-edi.png',
                    'fallbackImage' => '/assets/images/pastors/pastor-placeholder.svg',
                    'alt' => $pastor?->photo_alt ?? ('Gembala AOCC Semarang — '.($pastor?->name ?? 'Pdt. Henoch Edi')),
                ],
            ],
            'discoverPopups' => [
                'prinsip' => [
                    'type' => 'table',
                    'title' => $this->contentValue($contents, 'prinsip_title', "Nilai-Nilai Pelayanan GBT Ngesrep\n“Prinsip Pelayanan”"),
                    'rows' => $prinsipRows,
                ],
                'informasi' => [
                    'type' => 'article',
                    'title' => $this->contentValue($contents, 'informasi_title', 'Informasi AOCC'),
                    'introBeforeBold' => $this->contentValue($contents, 'informasi_intro', ''),
                    'introBold' => '',
                    'introAfterBold' => '',
                    'listIntro' => 'Nilai-nilai inti pelayanan GBT KAO Ngesrep (Prinsip Bethel):',
                    'bullets' => array_map(static fn (array $row): array => [
                        'lead' => $row['label'].':',
                        'body' => $row['text'],
                    ], $prinsipRows),
                    'closing' => $this->contentValue($contents, 'informasi_closing', ''),
                ],
                'gerakan' => [
                    'type' => 'table',
                    'title' => $this->contentValue($contents, 'gerakan_title', 'Gereja Yang Digerakkan Dengan Tujuan'),
                    'labelWidth' => '150px',
                    'rows' => $gerakanRows,
                ],
                'narahubung' => [
                    'type' => 'contact',
                    'title' => 'Hubungi Narahubung',
                    'sectionLabel' => 'KONTAK KAMI',
                    'contacts' => $contactPersons->map(static fn (ContactPerson $person): array => [
                        'name' => $person->name,
                        'role' => $person->role_label,
                        'whatsappNumber' => $person->whatsapp_number,
                        'whatsappUrl' => $person->resolvedWhatsappUrl(),
                    ])->values()->all(),
                ],
                'medsos' => [
                    'type' => 'social',
                    'title' => 'Media Sosial',
                    'sectionLabel' => 'MEDIA SOSIAL',
                ],
            ],
            'services' => $servicesMap,
            'growthGroups' => $growthGroups->values()->map(static function (GrowthGroup $group, int $index) use ($whatsappHref, $whatsappRaw): array {
                $urls = $group->galleryImageUrls();

                return [
                    'key' => $group->slug,
                    'num' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                    'title' => $group->name,
                    'tagline' => $group->tagline,
                    'scheduleLabel' => $group->schedule_label,
                    'description' => $group->description,
                    'whatsappUrl' => $group->resolvedWhatsappUrl() ?? $whatsappHref,
                    'whatsappNumber' => $group->resolvedWhatsappNumber() ?? $whatsappRaw,
                    'images' => array_map(static fn (string $url): array => [
                        'src' => $url,
                        'alt' => 'Komunitas '.$group->name.' AOCC Semarang',
                    ], $urls),
                ];
            })->all(),
            'sermons' => $sermons->map(function (Sermon $sermon): array {
                $lines = $this->splitTitleIntoTwoLines($sermon->title);
                $date = $sermon->sermon_date;
                $rawTime = trim((string) ($sermon->sermon_time ?: '09:00'));
                $timeDisplay = str_contains(strtoupper($rawTime), 'WIB') ? $rawTime : $rawTime.' WIB';

                return [
                    'id' => $sermon->id,
                    'title' => $sermon->title,
                    'cardTitleLines' => $lines,
                    'speaker' => $sermon->speaker_name,
                    'dateLabel' => $this->formatShortDate($date),
                    'fullDateLabel' => $this->formatFullDate($date),
                    'month' => (int) $date->format('n'),
                    'year' => (int) $date->format('Y'),
                    'timeLabel' => $timeDisplay,
                    'summary' => $sermon->summary ?: '',
                    'summaryHtml' => $this->richText->toSafeHtml($sermon->summary),
                    'viewsCount' => (int) ($sermon->views_count ?? 0),
                    'likesCount' => (int) ($sermon->likes_count ?? 0),
                    'youtubeUrl' => $sermon->youtube_url,
                    'youtubeVideoId' => $sermon->youtube_video_id,
                    'embedUrl' => $this->youtubeUrls->embedUrl($sermon->youtube_video_id),
                    'thumbnail' => $sermon->thumbnailUrl(),
                    'youtubeThumbnail' => $sermon->youtubeThumbnailUrl(),
                    'hasCustomUpload' => $sermon->hasCustomUploadedThumbnail(),
                    'fallbackImage' => '/assets/images/sermons/sermon-1-placeholder.svg',
                    'thumbnailAlt' => $sermon->title,
                ];
            })->values()->all(),
            'events' => $events->map(function (Event $event) use ($whatsappHref, $whatsappRaw): array {
                $startsAt = $event->starts_at;
                $galleryUrls = $event->galleryImageUrls();

                return [
                    'id' => $event->id,
                    'slug' => $event->slug,
                    'day' => $startsAt->format('d'),
                    'month' => self::MONTHS_SHORT[(int) $startsAt->format('n')] ?? strtoupper($startsAt->format('M')),
                    'title' => $event->title,
                    'summary' => $event->short_description,
                    'fullDescription' => $event->description,
                    'location' => $event->venue_name,
                    'address' => $event->address,
                    'time' => $startsAt->format('H.i').' WIB',
                    'thumbnail' => $event->thumbnailUrl(),
                    'gallery' => array_map(static fn (string $url): array => [
                        'src' => $url,
                        'alt' => $event->thumbnail_alt ?: $event->title,
                    ], $galleryUrls),
                    'fallbackImage' => '/assets/images/events/event-1-placeholder.svg',
                    'thumbnailAlt' => $event->thumbnail_alt ?: $event->title,
                    'ctaText' => $event->external_link_label ?: 'Daftar Sebagai Anggota AOCC Semarang',
                    'ctaHref' => $event->external_url ?: '#pendaftaran',
                    'contactName' => $event->contactPerson?->name,
                    'contactUrl' => $event->contactPerson?->resolvedWhatsappUrl() ?? $whatsappHref,
                    'contactNumber' => $event->contactPerson?->whatsapp_number ?? $whatsappRaw,
                ];
            })->values()->all(),
            'contact' => [
                'phoneDisplay' => $whatsappRaw,
                'phoneHref' => $whatsappHref,
                'email' => $this->contentValue($contents, 'church_email', 'gbtngesrep@gmail.com'),
                'youtubeChannelUrl' => $youtubeChannel,
                'socialLinks' => $mappedSocial,
            ],
        ];
    }

    /**
     * @param  Collection<string, SiteContent>  $contents
     */
    private function contentValue(Collection $contents, string $key, string $default): string
    {
        $item = $contents->get($key);

        if ($item === null || trim((string) $item->content_value) === '') {
            return $default;
        }

        return (string) $item->content_value;
    }

    private function resolveContentMedia(?SiteContent $item, string $defaultAsset): string
    {
        $raw = trim((string) $item?->content_value);

        if ($raw === '') {
            return '/'.ltrim($defaultAsset, '/');
        }

        if (str_starts_with($raw, 'uploads/')) {
            return '/media/'.$raw;
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        return '/'.ltrim($raw, '/');
    }

    /**
     * @return list<string>
     */
    private function splitTitleIntoTwoLines(string $title): array
    {
        $words = preg_split('/\s+/', trim($title)) ?: [];

        if (count($words) <= 2) {
            return [$title];
        }

        $mid = (int) ceil(count($words) / 2);

        return [
            implode(' ', array_slice($words, 0, $mid)),
            implode(' ', array_slice($words, $mid)),
        ];
    }

    private function formatShortDate(CarbonInterface $date): string
    {
        $month = self::MONTHS_TITLE[(int) $date->format('n')] ?? $date->format('M');

        return $date->format('j').' '.$month.' '.$date->format('Y');
    }

    private function formatFullDate(CarbonInterface $date): string
    {
        $month = self::MONTHS_FULL[(int) $date->format('n')] ?? $date->format('F');

        return $date->format('j').' '.$month.' '.$date->format('Y');
    }

    private function toWhatsappUrl(string $rawNumber): string
    {
        $digits = preg_replace('/\D+/', '', $rawNumber) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }
}
