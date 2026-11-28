<?php

namespace App\Modules\Messaging\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MemberNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Mobile app: the member's inbox of notices from the dashboard. */
class MemberNotificationsController extends Controller
{
    /** GET /api/notifications: the latest 50, newest first, and how many are unread. */
    public function index(Request $request): JsonResponse
    {
        $memberId = $request->user()->member_id;

        $notifications = MemberNotification::where('member_id', $memberId)
            ->latest('id')
            ->limit(50)
            ->get()
            ->map(fn (MemberNotification $n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'body' => $n->body,
                'data' => $n->data ?? (object) [],
                'read' => $n->read_at !== null,
                'created_at' => $n->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'notifications' => $notifications,
            'unread' => MemberNotification::where('member_id', $memberId)->whereNull('read_at')->count(),
        ]);
    }

    /** POST /api/notifications/read: marks all of the member's notices read. */
    public function markAllRead(Request $request): JsonResponse
    {
        MemberNotification::where('member_id', $request->user()->member_id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['unread' => 0]);
    }
}
