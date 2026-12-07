<?php

use Irnoti\Laravel\Facades\Irnoti;

// One irnoti key per customer: bind a client at request time.
$client = Irnoti::withApiKey($customer->irnoti_api_key);

$client->sms()->send(['text' => 'Welcome aboard!', 'to' => $customer->mobile]);
