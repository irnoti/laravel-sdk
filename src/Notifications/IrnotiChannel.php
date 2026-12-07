<?php

namespace Irnoti\Laravel\Notifications;

use Illuminate\Notifications\Notification;
use Irnoti\Client;

/**
 * SMS through irnoti as a Laravel notification channel.
 *
 * In the notification: `via() { return ['irnoti']; }` and `toIrnoti($notifiable) { return IrnotiMessage::create('Hi'); }`
 * (a plain string works too). The number comes from `routeNotificationForIrnoti()` on the notifiable.
 */
class IrnotiChannel
{
    public function __construct(private readonly Client $client)
    {
    }

    /** @return array<string,mixed>|null */
    public function send(mixed $notifiable, Notification $notification): ?array
    {
        $to = $notifiable->routeNotificationFor('irnoti', $notification);
        if (! $to) {
            return null;
        }
        $message = $notification->toIrnoti($notifiable);
        if (is_string($message)) {
            $message = IrnotiMessage::create($message);
        }

        return $this->client->sms()->send(array_filter([
            'to' => $to,
            'text' => $message->text,
            'lineId' => $message->lineId,
            'idempotencyKey' => $message->idempotencyKey,
        ], static fn ($v) => $v !== null));
    }
}
