<?php

use Irnoti\Laravel\Facades\Irnoti;
use Irnoti\Exceptions\IrnotiApiException;

try {
    $sent = Irnoti::sms()->send(['to' => '09121234567', 'text' => 'Your verification code is 48213.', 'idempotencyKey' => 'otp-9921']);
    // ['batchId' => '918', 'count' => 1, 'totalPrice' => '980', 'replayed' => false]
} catch (IrnotiApiException $e) {
    report($e);
}
