<?php

namespace App\Services;

use App\Models\PushSubscription;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    /** @param array{title: string, body: string, url: string} $payload */
    public function sendTo(User $user, array $payload): void
    {
        $config = config('services.webpush');

        if (blank($config['public_key'] ?? null) || blank($config['private_key'] ?? null)) {
            return;
        }

        $subscriptions = $user->pushSubscriptions;
        if ($subscriptions->isEmpty()) {
            return;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => $config['subject'],
                    'publicKey' => $config['public_key'],
                    'privateKey' => $config['private_key'],
                ],
            ]);

            foreach ($subscriptions as $stored) {
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint' => $stored->endpoint,
                        'publicKey' => $stored->public_key,
                        'authToken' => $stored->auth_token,
                        'contentEncoding' => $stored->content_encoding,
                    ]),
                    json_encode($payload, JSON_THROW_ON_ERROR),
                );
            }

            foreach ($webPush->flush() as $report) {
                if ($report->isSubscriptionExpired()) {
                    PushSubscription::where('endpoint', $report->getEndpoint())->delete();
                } elseif (! $report->isSuccess()) {
                    Log::warning('Pengiriman web push gagal.', [
                        'endpoint' => $report->getEndpoint(),
                        'reason' => $report->getReason(),
                    ]);
                }
            }
        } catch (\Throwable $exception) {
            Log::warning('Pengiriman web push gagal diproses.', ['exception' => $exception->getMessage()]);
        }
    }
}
