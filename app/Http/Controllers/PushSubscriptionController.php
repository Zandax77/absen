<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $subscriber = $this->resolveSubscriber($request);
        if (!$subscriber) {
            return response()->json(['message' => 'Sesi tidak valid.'], 401);
        }

        $validated = $request->validate([
            'endpoint' => 'required|url|max:2000',
            'keys.p256dh' => 'required|string|max:512',
            'keys.auth' => 'required|string|max:512',
            'contentEncoding' => 'nullable|string|max:32',
        ]);

        $endpoint = $validated['endpoint'];
        $endpointHash = hash('sha256', $endpoint);

        PushSubscription::updateOrCreate(
            ['endpoint_hash' => $endpointHash],
            [
                'subscriber_type' => $subscriber['type'],
                'subscriber_id' => $subscriber['id'],
                'endpoint' => $endpoint,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aesgcm',
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $subscriber = $this->resolveSubscriber($request);
        if (!$subscriber) {
            return response()->json(['message' => 'Sesi tidak valid.'], 401);
        }

        $validated = $request->validate([
            'endpoint' => 'required|url|max:2000',
        ]);

        PushSubscription::where('subscriber_type', $subscriber['type'])
            ->where('subscriber_id', $subscriber['id'])
            ->where('endpoint_hash', hash('sha256', $validated['endpoint']))
            ->delete();

        return response()->json(['ok' => true]);
    }

    public function test(Request $request, WebPushService $webPush): JsonResponse
    {
        $subscriber = $this->resolveSubscriber($request);
        if (!$subscriber) {
            return response()->json(['message' => 'Sesi tidak valid.'], 401);
        }

        $sent = $webPush->sendTestToSubscriber($subscriber['type'], $subscriber['id']);

        return response()->json([
            'ok' => $sent > 0,
            'sent' => $sent,
        ]);
    }

    private function resolveSubscriber(Request $request): ?array
    {
        if ($request->session()->get('portal_role') === 'wali' && $request->session()->has('wali_id')) {
            return [
                'type' => 'wali',
                'id' => (int) $request->session()->get('wali_id'),
            ];
        }

        if ($request->session()->has('bk_id')) {
            return [
                'type' => 'bk',
                'id' => (int) $request->session()->get('bk_id'),
            ];
        }

        return null;
    }
}
