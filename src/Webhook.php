<?php

namespace Irnoti\Laravel;

/** Re-export of {@see \Irnoti\Webhook} so Laravel apps can stay inside one namespace. */
final class Webhook
{
    public static function verify(string $rawBody, string $signatureHeader, string $secret, int $tolerance = 300): bool
    {
        return \Irnoti\Webhook::verify($rawBody, $signatureHeader, $secret, $tolerance);
    }

    /** @return array{id: string, event: string, createdAt: string, data: array<string, mixed>} */
    public static function parse(string $rawBody, string $signatureHeader, string $secret, int $tolerance = 300): array
    {
        return \Irnoti\Webhook::parse($rawBody, $signatureHeader, $secret, $tolerance);
    }
}
