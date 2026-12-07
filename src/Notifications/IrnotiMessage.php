<?php

namespace Irnoti\Laravel\Notifications;

/** What `toIrnoti()` returns: the text and, optionally, the sender line or an idempotency key. */
final class IrnotiMessage
{
    public function __construct(
        public string $text = '',
        public string|int|null $lineId = null,
        public ?string $idempotencyKey = null,
    ) {
    }

    public static function create(string $text = ''): self
    {
        return new self($text);
    }

    public function line(string|int $lineId): self
    {
        $this->lineId = $lineId;

        return $this;
    }

    public function idempotencyKey(string $key): self
    {
        $this->idempotencyKey = $key;

        return $this;
    }
}
