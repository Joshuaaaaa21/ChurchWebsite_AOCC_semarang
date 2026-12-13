<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use App\Services\RichTextFormatter;
use App\Services\YouTubeUrlService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SermonFeedController extends Controller
{
    public function __invoke(Request $request, YouTubeUrlService $youtubeUrls, RichTextFormatter $richText): JsonResponse
    {
        $perPage = min(max((int) $request->integer('per_page', 12), 1), 24);
        $month = $request->integer('month');
        $year = $request->integer('year');

        $query = Sermon::query()->published();

        if ($year >= 2000 && $year <= 2100) {
            $query->whereYear('sermon_date', $year);
        }

        if ($month >= 1 && $month <= 12) {
            $query->whereMonth('sermon_date', $month);
        }

        $paginator = $query->paginate($perPage);

        $items = collect($paginator->items())->map(static function (Sermon $sermon) use ($youtubeUrls, $richText): array {
            return [
                'id' => $sermon->id,
                'title' => $sermon->title,
                'speaker' => $sermon->speaker_name,
                'date' => $sermon->sermon_date->toDateString(),
                'month' => (int) $sermon->sermon_date->format('n'),
                'year' => (int) $sermon->sermon_date->format('Y'),
                'time' => $sermon->sermon_time,
                'youtube_url' => $sermon->youtube_url,
                'embed_url' => $youtubeUrls->embedUrl($sermon->youtube_video_id),
                'thumbnail_url' => $sermon->thumbnailUrl(),
                'summary' => $sermon->summary,
                'summary_html' => $richText->toSafeHtml($sermon->summary),
                'views_count' => (int) ($sermon->views_count ?? 0),
                'likes_count' => (int) ($sermon->likes_count ?? 0),
            ];
        })->values();

        return response()->json([
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }
}
