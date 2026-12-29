<?php

namespace Irnoti\Laravel;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\ServiceProvider;
use Irnoti\Client;
use Irnoti\Laravel\Notifications\IrnotiChannel;

class IrnotiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/irnoti.php', 'irnoti');

        $this->app->singleton(Client::class, function ($app) {
            $config = $app['config']->get('irnoti');
            $timeout = (int) $config['timeout'];

            // Requests go through Laravel's HTTP client so `Http::fake()` works in your own tests.
            $transport = static function (string $method, string $url, array $headers, ?string $body) use ($timeout): array {
                $contentType = $headers['Content-Type'] ?? 'application/json';
                unset($headers['Content-Type']);
                $request = Http::withHeaders($headers)->timeout($timeout);
                if ($body !== null) {
                    $request = $request->withBody($body, $contentType);
                }
                try {
                    $response = $request->send($method, $url);
                } catch (ConnectionException $e) {
                    throw new \RuntimeException('irnoti: ' . $e->getMessage(), 0, $e);
                }

                return [$response->status(), $response->body(), ['content-type' => (string) $response->header('Content-Type'), 'retry-after' => (string) $response->header('Retry-After')]];
            };

            return new Client(
                apiKey: (string) $config['key'],
                baseUrl: (string) $config['base_url'],
                timeout: $timeout,
                retries: (int) ($config['retries'] ?? 1),
                transport: $transport,
            );
        });

        $this->app->alias(Client::class, 'irnoti');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__ . '/../config/irnoti.php' => config_path('irnoti.php')], 'irnoti-config');
        }

        Notification::extend('irnoti', fn ($app) => $app->make(IrnotiChannel::class));
    }
}
