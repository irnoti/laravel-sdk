<?php

namespace Irnoti\Laravel\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Irnoti\Laravel\Facades\Irnoti;

/** Contract test through Laravel's HTTP client: every operation must reach the right HTTP method and path. */
class OperationsTest extends TestCase
{
    public function test_every_operation_hits_its_documented_route(): void
    {
        $ops = json_decode((string) file_get_contents(__DIR__ . '/operations.json'), true);
        $this->assertGreaterThan(100, count($ops));
        Http::fake(['*' => Http::response([])]);

        foreach ($ops as $op) {
            $args = [];
            foreach ($op['pathParams'] as $i => $_) {
                $args[] = "id{$i}";
            }
            $n = 0;
            $expected = '/v1' . preg_replace_callback('/\{\w+\}/', static function () use (&$n): string {
                return 'id' . $n++;
            }, $op['path']);

            Irnoti::{$op['prop']}()->{$op['name']}(...[...$args, []]);

            Http::assertSent(fn (Request $r) => $r->method() === $op['method'] && parse_url($r->url(), PHP_URL_PATH) === $expected);
        }
    }
}
