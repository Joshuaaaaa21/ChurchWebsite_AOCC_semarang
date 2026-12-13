<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use App\Services\HomePageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SermonEngagementController extends Controller
{
    public function recordView(Sermon $sermon): JsonResponse
    {
        if (! $sermon->is_published) {
            abort(404);
        }

        if (! Schema::hasColumn('sermons', 'views_count')) {
            return response()->json([
                'id' => $sermon->id,
                'viewsCount' => 0,
            ]);
        }

        $sermon->increment('views_count');
        HomePageService::clearCache();

        return response()->json([
            'id' => $sermon->id,
            'viewsCount' => (int) ($sermon->fresh()?->views_count ?? 0),
        ]);
    }

    public function toggleLike(Request $request, Sermon $sermon): JsonResponse
    {
        if (! $sermon->is_published) {
            abort(404);
        }

        $validated = $request->validate([
            'action' => ['nullable', 'string', 'in:like,unlike'],
        ]);

        $action = $validated['action'] ?? 'like';

        if (! Schema::hasColumn('sermons', 'likes_count')) {
            return response()->json([
                'id' => $sermon->id,
                'liked' => $action === 'like',
                'likesCount' => 0,
            ]);
        }

        if ($action === 'unlike') {
            Sermon::query()
                ->whereKey($sermon->id)
                ->where('likes_count', '>', 0)
                ->decrement('likes_count');
        } else {
            $sermon->increment('likes_count');
        }

        HomePageService::clearCache();

        return response()->json([
            'id' => $sermon->id,
            'liked' => $action === 'like',
            'likesCount' => (int) ($sermon->fresh()?->likes_count ?? 0),
        ]);
    }
}
