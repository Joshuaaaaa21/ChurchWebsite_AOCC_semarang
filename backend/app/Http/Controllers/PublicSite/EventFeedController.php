<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventFeedController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $perPage = min(max((int) $request->integer('per_page', 12), 1), 24);
        $paginator = Event::query()->published()->with('contactPerson')->paginate($perPage);

        $items = collect($paginator->items())->map(static function (Event $event): array {
            return [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'short_description' => $event->short_description,
                'description' => $event->description,
                'venue_name' => $event->venue_name,
                'address' => $event->address,
                'starts_at' => $event->starts_at->toIso8601String(),
                'ends_at' => $event->ends_at?->toIso8601String(),
                'thumbnail_url' => $event->thumbnailUrl(),
                'external_url' => $event->external_url,
                'external_link_label' => $event->external_link_label,
                'contact_person' => $event->contactPerson === null ? null : [
                    'name' => $event->contactPerson->name,
                    'whatsapp_url' => $event->contactPerson->resolvedWhatsappUrl(),
                ],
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
