<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    public function key(): JsonResponse
    {
        return response()->json(['publicKey' => config('services.webpush.public_key')]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                $host = parse_url($value, PHP_URL_HOST);
                $isHttps = parse_url($value, PHP_URL_SCHEME) === 'https';
                $pushServices = ['fcm.googleapis.com', 'push.services.mozilla.com', 'web.push.apple.com', 'notify.windows.com'];
                $isKnownPushService = is_string($host) && collect($pushServices)->contains(
                    fn (string $domain) => $host === $domain || str_ends_with($host, '.'.$domain),
                );

                if (! $isHttps || ! $isKnownPushService) {
                    $fail('Endpoint harus berasal dari layanan push browser yang didukung.');
                }
            }],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'in:aes128gcm,aesgcm'],
        ]);

        PushSubscription::updateOrCreate(
            ['endpoint' => $data['endpoint']],
            [
                'user_id' => $request->user()->id,
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
            ],
        );

        return response()->json(['message' => 'Langganan notifikasi berhasil diaktifkan.'], 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate(['endpoint' => ['required', 'url', 'max:2048']]);
        $request->user()->pushSubscriptions()->where('endpoint', $data['endpoint'])->delete();

        return response()->json(['message' => 'Langganan notifikasi berhasil dihentikan.']);
    }
}
