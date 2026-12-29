# irnoti/laravel

[![Packagist](https://img.shields.io/packagist/v/irnoti/laravel.svg)](https://packagist.org/packages/irnoti/laravel) [![tests](https://github.com/irnoti/laravel-sdk/actions/workflows/tests.yml/badge.svg)](https://github.com/irnoti/laravel-sdk/actions/workflows/tests.yml) [![license](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md)

Laravel SDK for the irnoti API (all services): facade, notification channel and an `Http::fake()`-friendly client.

```bash
composer require irnoti/laravel
php artisan vendor:publish --tag=irnoti-config   # optional
```

```dotenv
IRNOTI_API_KEY=irn_live_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

Requires PHP 8.2+ and Laravel 10, 11 or 12. It is a thin layer over the framework-agnostic [irnoti/sdk](https://github.com/irnoti/php-sdk).

```php
use Irnoti\Laravel\Facades\Irnoti;
use Irnoti\Exceptions\IrnotiApiException;

try {
    Irnoti::sms()->quote(['to' => '09121234567', 'text' => 'Hi']);                                   // exact price, no send
    Irnoti::sms()->send(['to' => '09121234567', 'text' => 'Hi', 'idempotencyKey' => 'order-42']);     // single / bulk / group / scheduled
    Irnoti::sms()->pattern(['code' => 'k3f9a2', 'to' => '09121234567', 'params' => ['code' => '4821']]); // approved OTP template
    Irnoti::email()->send(['from' => 'noreply@example.com', 'to' => 'ali@example.com', 'subject' => 'Hi', 'text' => 'Hello']);
    Irnoti::verify()->create(['to' => '09121234567']);                                               // OTP verification session
    Irnoti::ai()->chat(['messages' => [['role' => 'user', 'content' => 'Hello']]]);
} catch (IrnotiApiException $e) {
    report($e);
}
```

Or inject `Irnoti\Client` (a container singleton). Parameters are one array with the API's field names; path ids come first (`Irnoti::sms()->getMessage($id)`). Every call returns the decoded JSON (or raw text / bytes for CSV, audio and video) or throws `IrnotiApiException`.

- **Laravel-native:** auto-discovered provider, facade, publishable config. Requests go through `Illuminate\Http\Client`, so `Http::fake()` works in your tests.
- **Notifications:** `via()` returns `['irnoti']`, `toIrnoti()` returns an `IrnotiMessage` (or a string), and the notifiable has `routeNotificationForIrnoti()`. See `examples/notification.php`.
- **Webhooks:** `Irnoti\Laravel\Webhook::parse($request->getContent(), $signature, $secret)`; see `examples/webhook-controller.php`.
- **Multi-tenant:** `Irnoti::withApiKey($customerKey)` returns an independent client.

## Quickstart

New here? Follow **[QUICKSTART.md](QUICKSTART.md)**: install, get a key, send your first (free, sandbox) SMS in 5 minutes.

## What can this SDK do?

One client covers the whole irnoti API: **318 operations in 25 resources**. Each resource below maps to a section of the API docs at [irnoti.com/docs](https://irnoti.com/docs).

| Resource | Calls | Examples |
|---|---|---|
| `Irnoti::sms()` | 12 | `sos`, `send`, `quote`, `pattern`, … |
| `Irnoti::phonebook()` | 16 | `listGroups`, `createGroup`, `addContacts`, `getGroup`, … |
| `Irnoti::broker()` | 13 | `list`, `get`, `create`, `rename`, … |
| `Irnoti::wallet()` | 2 | `get`, `transactions` |
| `Irnoti::email()` | 65 | `send`, `getStatus`, `listOutbound`, `cancel`, … |
| `Irnoti::tts()` | 3 | `getSay`, `sayPost`, `info` |
| `Irnoti::ai()` | 10 | `models`, `balance`, `chat`, `images`, … |
| `Irnoti::video()` | 6 | `models`, `create`, `list`, `get`, … |
| `Irnoti::verify()` | 9 | `info`, `create`, `list`, `get`, … |
| `Irnoti::services()` | 13 | `availability`, `prices`, `intlRates`, `voicefiles`, … |
| `Irnoti::voip()` | 5 | `price`, `call`, `calls`, `otp`, … |
| `Irnoti::linkTracker()` | 5 | `send`, `holdouts`, `holdoutNow`, `campaigns`, … |
| `Irnoti::numberBanks()` | 4 | `list`, `facets`, `quote`, `send` |
| `Irnoti::projectSms()` | 5 | `send`, `pattern`, `quote`, `messages`, … |
| `Irnoti::bots()` | 11 | `info`, `list`, `get`, `customers`, … |
| `Irnoti::push()` | 41 | `listApps`, `getApp`, `createApp`, `updateApp`, … |
| `Irnoti::voipRouting()` | 20 | `listRoutes`, `putRoute`, `deleteRoute`, `routePreview`, … |
| `Irnoti::voipSip()` | 9 | `list`, `create`, `update`, `config`, … |
| `Irnoti::voipLive()` | 8 | `hangup`, `hold`, `transfer`, `spy`, … |
| `Irnoti::voipCampaign()` | 12 | `list`, `create`, `get`, `targets`, … |
| `Irnoti::voipRecords()` | 5 | `list`, `get`, `link`, `transcribe`, … |
| `Irnoti::voipReports()` | 7 | `summary`, `calls`, `csv`, `listBlock`, … |
| `Irnoti::voipFlow()` | 11 | `list`, `get`, `save`, `delete`, … |
| `Irnoti::voipNotify()` | 8 | `listSecrets`, `createSecret`, `deleteSecret`, `notifyJobs`, … |
| `Irnoti::voipWorkspaces()` | 18 | `list`, `create`, `get`, `rename`, … |

The complete list (every call with its HTTP route, scope and sandbox support) is in **[docs/API.md](docs/API.md)**. Every call is a thin wrapper over one HTTP endpoint and returns the API's JSON.

> Typical flow: list your lines → `sms.quote` → `sms.send` (with an `idempotencyKey`) → read the message or receive the webhook. Use an `irn_test_…` key and line `sandbox` while experimenting: nothing is sent or charged.

## Behaviour shared by all irnoti SDKs

- **Auth:** `Authorization: Bearer irn_live_…`. Use an `irn_test_…` key (with `lineId: "sandbox"` for SMS) to try the API for free. Keys carry scopes (`sms.send`, `sms.read`, `wallet.read`, `phonebook.read|write`, `bot.send|read`, `broker.read|write|request`, `verify.send|read`, `email.send|read|manage`, `tts.say`, `ai.*`, `video.create|read`, …); a missing scope is a `403`.
- **Money** is integer **Rial** returned as a **string** (`"1960"`): never parse it into a float.
- **Idempotency:** sends take an `idempotencyKey`; retrying with the same key never sends twice (`replayed: true`). Automatic retry rules: [docs/RELIABILITY.md](docs/RELIABILITY.md).
- **Errors:** one error type carrying the HTTP `status`, the API's machine `code` (`insufficient_balance`, `invalid_recipients`, `no_price`, … — empty for plain 401/403/404) and `details`, with helpers such as "insufficient balance", "rate limited" and "unauthenticated".
- **Limits:** SMS send 600 req/min, pattern 1200 req/min per IP (`429` when exceeded); other services have their own limits. See [docs/RELIABILITY.md](docs/RELIABILITY.md).
- **Webhooks:** verify the **raw** body against `X-Irnoti-Signature: t=<unix>,v1=<hex>` (HMAC-SHA256 of `"<t>.<body>"` with your `whsec_…` key); signatures older than 5 minutes are rejected.
- **Files and binary answers:** upload endpoints (phonebook CSV, email contacts) take a file; endpoints that answer with CSV, audio or video return text or bytes instead of JSON.
- Bot-builder creation/configuration and verify settings are panel-only; Telegram broker bots can be managed through the API.

## Reliability and API guarantees

| Question | Today |
|---|---|
| Stable API versioning? | `/v1`. Breaking changes get at least 6 months' notice, with `Deprecation` and `Sunset` headers. |
| Automated API contract tests? | Yes on the platform: routes, request schemas and the answers of the main endpoints. |
| Are breaking changes managed? | Yes: 6 months' notice. Pin the SDK version. |
| Same retry policy everywhere? | One rule for the server SDKs; mobile SDKs and webhooks have their own. This SDK retries once: safe calls, and a short `429`. |
| Rate limits per account, key, IP, service? | By client IP and endpoint, plus an optional daily quota per account. **Not** per access key. |
| Webhook retry and replay? | Retry: yes, 6 attempts over about 8.5 hours. Replay: yes, from the panel. |
| Published SLA / response time? | No. Live status: [irnoti.com/server-status](https://irnoti.com/server-status). |

Details: **[docs/RELIABILITY.md](docs/RELIABILITY.md)**.

Sibling SDKs: [Node.js](https://github.com/irnoti/node-sdk) · [Python](https://github.com/irnoti/python-sdk) · [PHP](https://github.com/irnoti/php-sdk) · [Go](https://github.com/irnoti/go-sdk) · [.NET](https://github.com/irnoti/dotnet-sdk) · [Rust](https://github.com/irnoti/rust-sdk). API reference: [irnoti.com/docs](https://irnoti.com/docs).

MIT licensed.
