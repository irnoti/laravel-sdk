<?php

namespace Irnoti\Laravel\Tests;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Irnoti\Client;
use Irnoti\Exceptions\IrnotiApiException;
use Irnoti\Laravel\Facades\Irnoti;
use Irnoti\Laravel\Webhook;

class FacadeTest extends TestCase
{
    public function test_facade_sends_through_laravels_http_client(): void
    {
        Http::fake(['irnoti.test/*' => Http::response(['batchId' => '1', 'count' => 1, 'totalPrice' => '980', 'replayed' => false])]);

        $r = Irnoti::sms()->send(['to' => '09121234567', 'text' => 'Hi', 'idempotencyKey' => 'k1']);

        $this->assertSame('980', $r['totalPrice']);
        Http::assertSent(function (Request $req) {
            return $req->method() === 'POST'
                && $req->url() === 'https://irnoti.test/v1/sms/send'
                && $req->hasHeader('Authorization', 'Bearer irn_test_key')
                && $req->hasHeader('Idempotency-Key', 'k1')
                && $req->data() === ['to' => '09121234567', 'text' => 'Hi'];
        });
    }

    public function test_get_query_and_binary_answers(): void
    {
        Http::fake([
            'irnoti.test/v1/sms/messages*' => Http::response([]),
            'irnoti.test/v1/tts/say' => Http::response("\x01\x02", 200, ['Content-Type' => 'audio/mpeg']),
        ]);

        Irnoti::sms()->listMessages(['take' => 5]);
        Http::assertSent(fn (Request $r) => $r->url() === 'https://irnoti.test/v1/sms/messages?take=5');
        $this->assertSame("\x01\x02", Irnoti::tts()->sayPost(['text' => 'hi']));
    }

    public function test_errors_become_irnoti_exceptions(): void
    {
        Http::fake(['*' => Http::response(['code' => 'insufficient_balance', 'message' => 'low'], 402)]);

        try {
            Irnoti::sms()->send(['to' => '0912', 'text' => 'x']);
            $this->fail('should throw');
        } catch (IrnotiApiException $e) {
            $this->assertTrue($e->isInsufficientBalance());
            $this->assertSame('insufficient_balance', $e->errorCode());
        }
    }

    public function test_connection_failures_are_retried_for_gets(): void
    {
        $calls = 0;
        Http::fake(function () use (&$calls) {
            $calls++;
            if ($calls === 1) {
                throw new ConnectionException('down');
            }

            return Http::response(['balance' => '5']);
        });

        $this->assertSame(['balance' => '5'], Irnoti::wallet()->get());
        $this->assertSame(2, $calls);
    }

    public function test_client_is_a_singleton_and_with_api_key_is_independent(): void
    {
        $this->assertSame($this->app->make(Client::class), $this->app->make('irnoti'));

        Http::fake(['*' => Http::response([])]);
        Irnoti::withApiKey('irn_live_other')->wallet()->get();
        Http::assertSent(fn (Request $r) => $r->hasHeader('Authorization', 'Bearer irn_live_other'));
    }

    public function test_webhook_helper(): void
    {
        $body = '{"id":"1","event":"message.delivered","createdAt":"x","data":{}}';
        $t = time();
        $sig = "t={$t},v1=" . hash_hmac('sha256', "{$t}.{$body}", 'whsec_test');

        $this->assertTrue(Webhook::verify($body, $sig, 'whsec_test'));
        $this->assertSame('message.delivered', Webhook::parse($body, $sig, 'whsec_test')['event']);
        $this->assertFalse(Webhook::verify($body, 'nonsense', 'whsec_test'));
    }
}
