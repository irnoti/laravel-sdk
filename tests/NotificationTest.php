<?php

namespace Irnoti\Laravel\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Irnoti\Laravel\Notifications\IrnotiMessage;

class NotificationTest extends TestCase
{
    public function test_irnoti_channel_sends_an_sms(): void
    {
        Http::fake(['*' => Http::response(['batchId' => '1'])]);

        (new Subscriber())->notify(new Welcome());

        Http::assertSent(fn (Request $r) => $r->url() === 'https://irnoti.test/v1/sms/send'
            && $r->data() === ['to' => '09121234567', 'text' => 'Welcome!', 'lineId' => 'sandbox']
            && $r->hasHeader('Idempotency-Key', 'welcome-1'));
    }

    public function test_notifiable_without_a_number_is_skipped(): void
    {
        Http::fake();
        (new Subscriber(null))->notify(new Welcome());
        Http::assertNothingSent();
    }

    public function test_plain_string_message(): void
    {
        Http::fake(['*' => Http::response([])]);
        (new Subscriber())->notify(new class extends Notification {
            public function via($n): array
            {
                return ['irnoti'];
            }

            public function toIrnoti($n): string
            {
                return 'plain';
            }
        });
        Http::assertSent(fn (Request $r) => $r->data() === ['to' => '09121234567', 'text' => 'plain']);
    }
}

class Subscriber
{
    use Notifiable;

    public function __construct(private ?string $mobile = '09121234567')
    {
    }

    public function routeNotificationForIrnoti(): ?string
    {
        return $this->mobile;
    }
}

class Welcome extends Notification
{
    public function via($notifiable): array
    {
        return ['irnoti'];
    }

    public function toIrnoti($notifiable): IrnotiMessage
    {
        return IrnotiMessage::create('Welcome!')->line('sandbox')->idempotencyKey('welcome-1');
    }
}
