# all services: API reference

Generated from the irnoti API reference. Every call is a thin wrapper over one HTTP endpoint (`https://api.irnoti.com/v1` + path). *Scope* is the API-key scope the call needs; *sandbox* means an `irn_test_…` key works.

## sms

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::sms()->sos($params)` | `POST /sms/sos` | `sms.send` | — | ارسال تضمین‌شده (SOS) |
| `Irnoti::sms()->send($params)` | `POST /sms/send` | `sms.send` | yes | ارسال پیامک |
| `Irnoti::sms()->quote($params)` | `POST /sms/quote` | `sms.read` | yes | برآورد هزینه |
| `Irnoti::sms()->pattern($params)` | `POST /sms/pattern` | `sms.send` | yes | ارسال پترن (قالب) |
| `Irnoti::sms()->listMessages($params)` | `GET /sms/messages` | `sms.read` | yes | فهرست پیام‌ها |
| `Irnoti::sms()->getMessage($id)` | `GET /sms/messages/{id}` | `sms.read` | yes | جزئیات یک پیام |
| `Irnoti::sms()->listLines()` | `GET /sms/lines` | `sms.read` | — | خطوط من |
| `Irnoti::sms()->scheduled()` | `GET /sms/scheduled` | `sms.read` | — | ارسال‌های زمان‌بندی‌شده و تدریجی |
| `Irnoti::sms()->cancelBatch($id)` | `POST /sms/batches/{id}/cancel` | `sms.send` | — | لغو دستهٔ زمان‌بندی‌شده |
| `Irnoti::sms()->batchPause($id)` | `POST /sms/batches/{id}/pause` | `sms.send` | — | توقف ارسال تدریجی |
| `Irnoti::sms()->batchResume($id)` | `POST /sms/batches/{id}/resume` | `sms.send` | — | ادامهٔ ارسال تدریجی |
| `Irnoti::sms()->check($id)` | `POST /sms/messages/{id}/check` | `sms.read` | — | استعلام فوری وضعیت تحویل |

## phonebook

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::phonebook()->listGroups()` | `GET /phonebook/groups` | `phonebook.read` | — | گروه‌های دفترچه تلفن |
| `Irnoti::phonebook()->createGroup($params)` | `POST /phonebook/groups` | `phonebook.write` | — | ساخت گروه |
| `Irnoti::phonebook()->addContacts($id, $params)` | `POST /phonebook/groups/{id}/contacts` | `phonebook.write` | — | افزودن مخاطب |
| `Irnoti::phonebook()->getGroup($id)` | `GET /phonebook/groups/{id}` | `phonebook.read` | — | جزئیات گروه |
| `Irnoti::phonebook()->updateGroup($id, $params)` | `PATCH /phonebook/groups/{id}` | `phonebook.write` | — | ویرایش گروه |
| `Irnoti::phonebook()->deleteGroup($id)` | `DELETE /phonebook/groups/{id}` | `phonebook.write` | — | حذف گروه |
| `Irnoti::phonebook()->listGroupContacts($id, $params)` | `GET /phonebook/groups/{id}/contacts` | `phonebook.read` | — | مخاطبین یک گروه |
| `Irnoti::phonebook()->importContacts($id, $params)` | `POST /phonebook/groups/{id}/import` | `phonebook.write` | — | درون‌ریزی مخاطب از فایل |
| `Irnoti::phonebook()->addGroupMembers($id, $params)` | `POST /phonebook/groups/{id}/members` | `phonebook.write` | — | افزودن مخاطب موجود به گروه |
| `Irnoti::phonebook()->removeGroupMember($id, $contactId)` | `DELETE /phonebook/groups/{id}/contacts/{contactId}` | `phonebook.write` | — | خروج یک مخاطب از گروه |
| `Irnoti::phonebook()->removeGroupMembers($id, $params)` | `POST /phonebook/groups/{id}/members/remove` | `phonebook.write` | — | خروج چند مخاطب از گروه |
| `Irnoti::phonebook()->listContacts($params)` | `GET /phonebook/contacts` | `phonebook.read` | — | همهٔ مخاطبان |
| `Irnoti::phonebook()->createContact($params)` | `POST /phonebook/contacts` | `phonebook.write` | — | ساخت مخاطب |
| `Irnoti::phonebook()->deleteContacts($params)` | `POST /phonebook/contacts/delete` | `phonebook.write` | — | حذف گروهی مخاطبان |
| `Irnoti::phonebook()->updateContact($id, $params)` | `PATCH /phonebook/contacts/{id}` | `phonebook.write` | — | ویرایش مخاطب |
| `Irnoti::phonebook()->deleteContact($id)` | `DELETE /phonebook/contacts/{id}` | `phonebook.write` | — | حذف مخاطب |

## broker

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::broker()->list()` | `GET /broker/bots` | `broker.read` | — | فهرست سرویس‌ها |
| `Irnoti::broker()->get($id)` | `GET /broker/bots/{id}` | `broker.read` | — | مشاهدهٔ یک ربات |
| `Irnoti::broker()->create($params)` | `POST /broker/bots` | `broker.write` | — | ثبت سرویس |
| `Irnoti::broker()->rename($id, $params)` | `PATCH /broker/bots/{id}` | `broker.write` | — | ویرایش نام |
| `Irnoti::broker()->replaceToken($id, $params)` | `PUT /broker/bots/{id}/token` | `broker.write` | — | تعویض توکن |
| `Irnoti::broker()->rotate($id)` | `POST /broker/bots/{id}/rotate` | `broker.write` | — | لینک جدید |
| `Irnoti::broker()->delete($id)` | `DELETE /broker/bots/{id}` | `broker.write` | — | حذف ربات |
| `Irnoti::broker()->request($id, $params)` | `POST /broker/bots/{id}/request` | `broker.request` | — | ارسال درخواست به تلگرام |
| `Irnoti::broker()->getUpdates($id, $params)` | `POST /broker/bots/{id}/updates` | `broker.request` | — | دریافت درخواست‌ها (Polling) |
| `Irnoti::broker()->getWebhook($id)` | `GET /broker/bots/{id}/webhook` | `broker.read` | — | وضعیت وب‌هوک |
| `Irnoti::broker()->setWebhook($id, $params)` | `PUT /broker/bots/{id}/webhook` | `broker.write` | — | تنظیم آدرس بازگشتی (وب‌هوک) |
| `Irnoti::broker()->deleteWebhook($id)` | `DELETE /broker/bots/{id}/webhook` | `broker.write` | — | حذف وب‌هوک |
| `Irnoti::broker()->move($id, $params)` | `POST /broker/bots/{id}/move` | `broker.write` | — | انتقال ربات به پروژه |

## wallet

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::wallet()->get()` | `GET /wallet` | `wallet.read` | — | اعتبار |
| `Irnoti::wallet()->transactions($params)` | `GET /wallet/transactions` | `wallet.read` | — | تراکنش‌های کیف پول |

## email

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::email()->send($params)` | `POST /email/send` | `email.send` | — | ارسال ایمیل |
| `Irnoti::email()->getStatus($id)` | `GET /email/outbound/{id}` | `email.read` | — | وضعیت و رویدادهای یک ایمیل |
| `Irnoti::email()->listOutbound($params)` | `GET /email/outbound` | `email.read` | — | فهرست ایمیل‌های ارسالی |
| `Irnoti::email()->cancel($id)` | `POST /email/outbound/{id}/cancel` | `email.send` | — | لغو ایمیل زمان‌بندی‌شده |
| `Irnoti::email()->otp($params)` | `GET /email/otp` | `email.read` | — | آخرین کدهای تأیید در صندوق |
| `Irnoti::email()->otpWait($params)` | `GET /email/otp/wait` | `email.read` | — | انتظار برای کد تأیید جدید |
| `Irnoti::email()->listMessages($params)` | `GET /email/messages` | `email.read` | — | فهرست نامه‌های دریافتی |
| `Irnoti::email()->getMessage($id, $params)` | `GET /email/messages/{id}` | `email.read` | — | خواندن یک نامه |
| `Irnoti::email()->messageActions($params)` | `POST /email/messages/actions` | `email.manage` | — | عملیات روی نامه‌ها |
| `Irnoti::email()->listDomains()` | `GET /email/domains` | `email.read` | — | فهرست دامنه‌ها |
| `Irnoti::email()->addDomain($params)` | `POST /email/domains` | `email.manage` | — | افزودن دامنه |
| `Irnoti::email()->checkDomain($id)` | `POST /email/domains/{id}/check` | `email.manage` | — | بررسی رکوردهای DNS |
| `Irnoti::email()->createMailbox($params)` | `POST /email/mailboxes` | `email.manage` | — | ساخت صندوق سازمانی |
| `Irnoti::email()->putTemplate($params)` | `PUT /email/templates` | `email.manage` | — | ساخت یا بروزرسانی قالب |
| `Irnoti::email()->addSuppression($params)` | `POST /email/suppressions` | `email.manage` | — | افزودن به فهرست ممنوعه |
| `Irnoti::email()->me()` | `GET /email/me` | `email.read` | — | وضعیت اشتراک و مصرف ایمیل |
| `Irnoti::email()->info()` | `GET /email/info` | `email.read` | — | نشانی SMTP و رویدادهای وب‌هوک |
| `Irnoti::email()->report($params)` | `GET /email/report` | `email.read` | — | گزارش مصرف و کیفیت ارسال |
| `Irnoti::email()->outboundCsv($params)` | `GET /email/outbound.csv` | `email.read` | — | خروجی CSV ارسال‌ها |
| `Irnoti::email()->counts($params)` | `GET /email/counts` | `email.read` | — | تعداد خوانده‌نشده‌ها |
| `Irnoti::email()->thread($threadId)` | `GET /email/threads/{threadId}` | `email.read` | — | رشتهٔ گفتگو |
| `Irnoti::email()->check($params)` | `POST /email/check` | `email.send` | — | اسپم‌سنج پیش از ارسال |
| `Irnoti::email()->checkSender($id)` | `POST /email/messages/{id}/check-sender` | `email.read` | — | بررسی اصالت فرستنده |
| `Irnoti::email()->saveDraft($params)` | `POST /email/drafts` | `email.manage` | — | ذخیرهٔ پیش‌نویس |
| `Irnoti::email()->emptyFolder($params)` | `POST /email/messages/empty` | `email.manage` | — | خالی‌کردن سطل زباله یا هرزنامه |
| `Irnoti::email()->sync($params)` | `POST /email/sync` | `email.read` | — | همگام‌سازی فوری صندوق |
| `Irnoti::email()->listMailboxes()` | `GET /email/mailboxes` | `email.read` | — | فهرست صندوق‌ها |
| `Irnoti::email()->mailboxSettings($id)` | `GET /email/mailboxes/{id}/settings` | `email.read` | — | تنظیمات اتصال نرم‌افزار ایمیل |
| `Irnoti::email()->updateMailbox($id, $params)` | `PATCH /email/mailboxes/{id}` | `email.manage` | — | ویرایش صندوق |
| `Irnoti::email()->resetMailboxPassword($id, $params)` | `POST /email/mailboxes/{id}/password` | `email.manage` | — | رمز جدید صندوق |
| `Irnoti::email()->deleteMailbox($id)` | `DELETE /email/mailboxes/{id}` | `email.manage` | — | حذف صندوق |
| `Irnoti::email()->getDomain($id)` | `GET /email/domains/{id}` | `email.read` | — | جزئیات دامنه و رکوردهای DNS |
| `Irnoti::email()->setCatchAll($id, $params)` | `PUT /email/domains/{id}/catch-all` | `email.manage` | — | تنظیم Catch-all |
| `Irnoti::email()->deleteDomain($id)` | `DELETE /email/domains/{id}` | `email.manage` | — | حذف دامنه |
| `Irnoti::email()->listAliases($id)` | `GET /email/domains/{id}/aliases` | `email.read` | — | فهرست نام‌های مستعار |
| `Irnoti::email()->addAlias($id, $params)` | `POST /email/domains/{id}/aliases` | `email.manage` | — | افزودن نام مستعار |
| `Irnoti::email()->updateAlias($id, $params)` | `PATCH /email/aliases/{id}` | `email.manage` | — | ویرایش مقصدهای نام مستعار |
| `Irnoti::email()->deleteAlias($id)` | `DELETE /email/aliases/{id}` | `email.manage` | — | حذف نام مستعار |
| `Irnoti::email()->listContacts($params)` | `GET /email/contacts` | `email.read` | — | فهرست مخاطبین |
| `Irnoti::email()->addContact($params)` | `POST /email/contacts` | `email.manage` | — | افزودن مخاطب |
| `Irnoti::email()->updateContact($id, $params)` | `PATCH /email/contacts/{id}` | `email.manage` | — | ویرایش مخاطب |
| `Irnoti::email()->deleteContact($id)` | `DELETE /email/contacts/{id}` | `email.manage` | — | حذف مخاطب |
| `Irnoti::email()->contactsCsv()` | `GET /email/contacts.csv` | `email.read` | — | خروجی CSV مخاطبین |
| `Irnoti::email()->importContactsCsv($params)` | `POST /email/contacts/import/csv` | `email.manage` | — | ورود مخاطبین از CSV |
| `Irnoti::email()->importContactsVcard($params)` | `POST /email/contacts/import/vcard` | `email.manage` | — | ورود مخاطبین از vCard |
| `Irnoti::email()->listLabels()` | `GET /email/labels` | `email.read` | — | فهرست برچسب‌ها |
| `Irnoti::email()->addLabel($params)` | `POST /email/labels` | `email.manage` | — | ساخت برچسب |
| `Irnoti::email()->updateLabel($id, $params)` | `PATCH /email/labels/{id}` | `email.manage` | — | ویرایش برچسب |
| `Irnoti::email()->deleteLabel($id)` | `DELETE /email/labels/{id}` | `email.manage` | — | حذف برچسب |
| `Irnoti::email()->listRules()` | `GET /email/rules` | `email.read` | — | فهرست قوانین |
| `Irnoti::email()->addRule($params)` | `POST /email/rules` | `email.manage` | — | ساخت قانون |
| `Irnoti::email()->updateRule($id, $params)` | `PATCH /email/rules/{id}` | `email.manage` | — | ویرایش قانون |
| `Irnoti::email()->deleteRule($id)` | `DELETE /email/rules/{id}` | `email.manage` | — | حذف قانون |
| `Irnoti::email()->listTemplates()` | `GET /email/templates` | `email.read` | — | فهرست قالب‌ها |
| `Irnoti::email()->deleteTemplate($id)` | `DELETE /email/templates/{id}` | `email.manage` | — | حذف قالب |
| `Irnoti::email()->listSuppressions()` | `GET /email/suppressions` | `email.read` | — | فهرست ممنوعه |
| `Irnoti::email()->removeSuppression($params)` | `DELETE /email/suppressions` | `email.manage` | — | خارج‌کردن از فهرست ممنوعه |
| `Irnoti::email()->listOtpRelays()` | `GET /email/otp-relays` | `email.read` | — | فهرست بازارسال کد تأیید |
| `Irnoti::email()->addOtpRelay($params)` | `POST /email/otp-relays` | `email.manage` | — | ساخت بازارسال کد تأیید |
| `Irnoti::email()->verifyOtpRelay($id, $params)` | `POST /email/otp-relays/{id}/verify` | `email.manage` | — | تأیید مقصد بازارسال |
| `Irnoti::email()->resendOtpRelay($id)` | `POST /email/otp-relays/{id}/resend` | `email.manage` | — | ارسال دوباره کد تأیید مقصد |
| `Irnoti::email()->testOtpRelay($id)` | `POST /email/otp-relays/{id}/test` | `email.manage` | — | ارسال آزمایشی |
| `Irnoti::email()->toggleOtpRelay($id, $params)` | `PATCH /email/otp-relays/{id}` | `email.manage` | — | روشن یا خاموش کردن بازارسال |
| `Irnoti::email()->deleteOtpRelay($id)` | `DELETE /email/otp-relays/{id}` | `email.manage` | — | حذف بازارسال |
| `Irnoti::email()->senderIcon($domain)` | `GET /email/sender-icon/{domain}` | `email.read` | — | آیکن فرستنده |

## tts

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::tts()->getSay($params)` | `GET /tts/say` | `tts.say` | yes | تبدیل متن به گفتار (GET) |
| `Irnoti::tts()->sayPost($params)` | `POST /tts/say` | `tts.say` | yes | تبدیل متن به گفتار (POST) |
| `Irnoti::tts()->info()` | `GET /public/tts/info` | — | — | صداها، قالب‌ها و تعرفهٔ TTS |

## ai

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::ai()->models()` | `GET /ai/models` | `ai.read` | — | فهرست مدل‌های هوش مصنوعی |
| `Irnoti::ai()->balance()` | `GET /ai/balance` | `ai.read` | — | موجودی اعتبار هوش مصنوعی |
| `Irnoti::ai()->chat($params)` | `POST /ai/chat/completions` | `ai.chat` | — | گفتگو با مدل (Chat Completions) |
| `Irnoti::ai()->images($params)` | `POST /ai/images/generations` | `ai.image` | — | ساخت تصویر |
| `Irnoti::ai()->embeddings($params)` | `POST /ai/embeddings` | `ai.embed` | — | بردار معنایی (Embedding) |
| `Irnoti::ai()->moderations($params)` | `POST /ai/moderations` | `ai.moderate` | — | پایش محتوا (Moderation) |
| `Irnoti::ai()->transcriptions($params)` | `POST /ai/audio/transcriptions` | `ai.stt` | — | تبدیل گفتار به متن |
| `Irnoti::ai()->decisions($params)` | `POST /ai/decisions` | `ai.decide` | — | تصمیم‌گیری (پرسش نوع‌دار) |
| `Irnoti::ai()->rerank($params)` | `POST /ai/rerank` | `ai.rerank` | — | مرتب‌سازی بر اساس ربط (Rerank) |
| `Irnoti::ai()->audio($params)` | `POST /ai/audio/generations` | `ai.audio` | — | ساخت موسیقی و افکت صوتی |

## video

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::video()->models()` | `GET /video/models` | `video.read` | — | فهرست مدل‌های ویدئو |
| `Irnoti::video()->create($params)` | `POST /video/jobs` | `video.create` | — | ثبت درخواست ساخت ویدئو |
| `Irnoti::video()->list($params)` | `GET /video/jobs` | `video.read` | — | فهرست ویدئوها |
| `Irnoti::video()->get($id)` | `GET /video/jobs/{id}` | `video.read` | — | وضعیت یک ویدئو |
| `Irnoti::video()->cancel($id)` | `POST /video/jobs/{id}/cancel` | `video.create` | — | لغو ساخت ویدئو |
| `Irnoti::video()->file($id)` | `GET /video/jobs/{id}/file` | `video.read` | — | دریافت فایل ویدئو |

## verify

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::verify()->info()` | `GET /verify/info` | `verify.read` | — | قیمت هر تأیید |
| `Irnoti::verify()->create($params)` | `POST /verify/sessions` | `verify.send` | yes | شروع نشست تأیید |
| `Irnoti::verify()->list($params)` | `GET /verify/sessions` | `verify.read` | — | فهرست نشست‌های تأیید |
| `Irnoti::verify()->get($id)` | `GET /verify/sessions/{id}` | `verify.read` | — | وضعیت یک نشست |
| `Irnoti::verify()->cancel($id)` | `POST /verify/sessions/{id}/cancel` | `verify.send` | — | لغو نشست |
| `Irnoti::verify()->stats()` | `GET /verify/stats` | `verify.read` | — | آمار تأیید |
| `Irnoti::verify()->publicInfo($token)` | `GET /verify/{token}` | — | — | اطلاعات صفحهٔ تأیید |
| `Irnoti::verify()->publicConfirm($token, $params)` | `POST /verify/{token}/confirm` | — | — | تأیید نشست با کاربر |
| `Irnoti::verify()->publicResend($token)` | `POST /verify/{token}/resend` | — | — | ارسال دوبارهٔ کد |

## services

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::services()->availability()` | `GET /services/availability` | `sms.read` | — | سرویس‌های فعال |
| `Irnoti::services()->prices()` | `GET /services/prices` | `sms.read` | — | تعرفهٔ سرویس‌ها |
| `Irnoti::services()->intlRates()` | `GET /services/international/rates` | `sms.read` | — | نرخ پیامک بین‌المللی |
| `Irnoti::services()->voicefiles()` | `GET /services/voicefile/files` | `sms.read` | — | پیام‌های صوتی آماده |
| `Irnoti::services()->smartApps()` | `GET /services/smart/apps` | `sms.read` | — | اپ‌های اعلان برای ارسال هوشمند |
| `Irnoti::services()->route($product)` | `GET /services/{product}/route` | `sms.read` | — | خط ارسال سرویس |
| `Irnoti::services()->audience($product)` | `GET /services/{product}/audience` | `sms.read` | — | تعداد مخاطب موجود |
| `Irnoti::services()->quote($product, $params)` | `POST /services/{product}/quote` | `sms.read` | — | برآورد قیمت سفارش |
| `Irnoti::services()->create($product, $params)` | `POST /services/{product}` | `sms.send` | — | ثبت سفارش سرویس |
| `Irnoti::services()->list($product)` | `GET /services/{product}` | `sms.read` | — | سفارش‌های یک سرویس |
| `Irnoti::services()->get($product, $id)` | `GET /services/{product}/{id}` | `sms.read` | — | جزئیات سفارش |
| `Irnoti::services()->refresh($product, $id)` | `POST /services/{product}/{id}/refresh` | `sms.read` | — | به‌روزرسانی وضعیت سفارش |
| `Irnoti::services()->cancel($product, $id)` | `POST /services/{product}/{id}/cancel` | `sms.send` | — | لغو سفارش |

## voip

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voip()->price()` | `GET /voip/price` | `sms.read` | — | تعرفهٔ تماس |
| `Irnoti::voip()->call($params)` | `POST /voip/calls` | `sms.send` | — | برقراری تماس (Click-to-Call) |
| `Irnoti::voip()->calls($params)` | `GET /voip/calls` | `sms.read` | — | تاریخچهٔ تماس‌ها |
| `Irnoti::voip()->otp()` | `POST /voip/otp` | `sms.send` | — | کد تأیید صوتی |
| `Irnoti::voip()->live()` | `GET /voip/live` | `sms.read` | — | تماس‌های زنده |

## linkTracker

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::linkTracker()->send($params)` | `POST /link-tracker/send` | `sms.send` | — | ارسال با لینک کوتاه ردیابی‌شده |
| `Irnoti::linkTracker()->holdouts()` | `GET /link-tracker/holdouts` | `sms.read` | — | آزمون‌های در انتظار تصمیم |
| `Irnoti::linkTracker()->holdoutNow($id)` | `POST /link-tracker/holdouts/{id}/send-now` | `sms.send` | — | تعیین فوری برندهٔ آزمون |
| `Irnoti::linkTracker()->campaigns()` | `GET /link-tracker/campaigns` | `sms.read` | — | کمپین‌های لینک‌دار |
| `Irnoti::linkTracker()->campaign($batchId)` | `GET /link-tracker/campaigns/{batchId}` | `sms.read` | — | گزارش کمپین لینک‌دار |

## numberBanks

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::numberBanks()->list()` | `GET /number-banks` | `sms.read` | — | فهرست بانک‌های شماره |
| `Irnoti::numberBanks()->facets($id)` | `GET /number-banks/{id}/facets` | `sms.read` | — | فیلترهای بانک |
| `Irnoti::numberBanks()->quote($params)` | `POST /number-banks/quote` | `sms.read` | — | برآورد هزینهٔ ارسال از بانک |
| `Irnoti::numberBanks()->send($params)` | `POST /number-banks/send` | `sms.send` | — | ارسال به شماره‌های بانک |

## projectSms

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::projectSms()->send($params)` | `POST /project-sms/send` | `project.sms.send` | — | ارسال پیامک پروژه |
| `Irnoti::projectSms()->pattern($params)` | `POST /project-sms/pattern` | `project.sms.send` | — | ارسال پترن پروژه |
| `Irnoti::projectSms()->quote($params)` | `POST /project-sms/quote` | `project.sms.read` | — | برآورد هزینهٔ پیامک پروژه |
| `Irnoti::projectSms()->messages($params)` | `GET /project-sms/messages` | `project.sms.read` | — | پیام‌های پروژه |
| `Irnoti::projectSms()->usage($params)` | `GET /project-sms/usage` | `project.sms.read` | — | مصرف بستهٔ پروژه |

## bots

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::bots()->info()` | `GET /botbuilder/info` | `bot.read` | — | اطلاعات ربات‌ساز |
| `Irnoti::bots()->list($params)` | `GET /botbuilder/bots` | `bot.read` | — | فهرست ربات‌ها |
| `Irnoti::bots()->get($id)` | `GET /botbuilder/bots/{id}` | `bot.read` | — | جزئیات ربات |
| `Irnoti::bots()->customers($id, $params)` | `GET /botbuilder/bots/{id}/customers` | `bot.read` | — | مشتریان ربات |
| `Irnoti::bots()->subscribers($id, $params)` | `GET /botbuilder/bots/{id}/subscribers` | `bot.read` | — | مشترکین ربات |
| `Irnoti::bots()->messages($id, $params)` | `GET /botbuilder/bots/{id}/messages` | `bot.read` | — | پیام‌های ارسالی ربات |
| `Irnoti::bots()->stats($id)` | `GET /botbuilder/bots/{id}/stats` | `bot.read` | — | آمار ارسال ربات |
| `Irnoti::bots()->shopOrders($id, $params)` | `GET /botbuilder/bots/{id}/shop/orders` | `bot.read` | — | سفارش‌های فروشگاه ربات |
| `Irnoti::bots()->shopStats($id)` | `GET /botbuilder/bots/{id}/shop/stats` | `bot.read` | — | آمار فروشگاه ربات |
| `Irnoti::bots()->send($id, $params)` | `POST /botbuilder/bots/{id}/send` | `bot.send` | — | ارسال پیام از ربات |
| `Irnoti::bots()->otp($id, $params)` | `POST /botbuilder/bots/{id}/otp` | `bot.send` | — | ارسال کد تأیید از ربات |

## push

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::push()->listApps($params)` | `GET /sdk-apps` | `broker.read` | — | فهرست اپ‌های پوش |
| `Irnoti::push()->getApp($id)` | `GET /sdk-apps/{id}` | `broker.read` | — | جزئیات اپ پوش |
| `Irnoti::push()->createApp($params)` | `POST /sdk-apps` | `broker.write` | — | ساخت اپ پوش |
| `Irnoti::push()->updateApp($id, $params)` | `PATCH /sdk-apps/{id}` | `broker.write` | — | ویرایش اپ پوش |
| `Irnoti::push()->appCredential($id, $params)` | `PUT /sdk-apps/{id}/credential` | `broker.write` | — | جایگزینی اعتبارنامهٔ Firebase |
| `Irnoti::push()->rotateApp($id)` | `POST /sdk-apps/{id}/rotate-key` | `broker.write` | — | چرخش کلید عمومی |
| `Irnoti::push()->moveApp($id, $params)` | `POST /sdk-apps/{id}/move` | `broker.write` | — | انتقال اپ به پروژه |
| `Irnoti::push()->deleteApp($id)` | `DELETE /sdk-apps/{id}` | `broker.write` | — | حذف اپ پوش |
| `Irnoti::push()->listDevices($id, $params)` | `GET /sdk-apps/{id}/devices` | `broker.read` | — | دستگاه‌های اپ |
| `Irnoti::push()->device($id, $deviceId)` | `GET /sdk-apps/{id}/devices/{deviceId}` | `broker.read` | — | جزئیات دستگاه |
| `Irnoti::push()->deleteDevice($id, $deviceId)` | `DELETE /sdk-apps/{id}/devices/{deviceId}` | `broker.write` | — | حذف دستگاه |
| `Irnoti::push()->contactLookup($id, $params)` | `GET /sdk-apps/{id}/contacts` | `broker.write` | — | جست‌وجوی مخاطب برای اتصال |
| `Irnoti::push()->deviceLink($id, $deviceId, $params)` | `PUT /sdk-apps/{id}/devices/{deviceId}/contact` | `broker.write` | — | اتصال دستگاه به مخاطب |
| `Irnoti::push()->deviceUnlink($id, $deviceId)` | `DELETE /sdk-apps/{id}/devices/{deviceId}/contact` | `broker.write` | — | جدا کردن دستگاه از مخاطب |
| `Irnoti::push()->send($id, $params)` | `POST /sdk-apps/{id}/send` | `broker.write` | — | ارسال پوش |
| `Irnoti::push()->cancelMessage($id, $messageId)` | `POST /sdk-apps/{id}/messages/{messageId}/cancel` | `broker.write` | — | لغو پوش زمان‌بندی‌شده |
| `Irnoti::push()->listMessages($id, $params)` | `GET /sdk-apps/{id}/messages` | `broker.read` | — | پوش‌های ارسالی |
| `Irnoti::push()->messageStats($id, $messageId)` | `GET /sdk-apps/{id}/messages/{messageId}/stats` | `broker.read` | — | آمار یک پوش |
| `Irnoti::push()->messagesCsv($id)` | `GET /sdk-apps/{id}/messages/export.csv` | `broker.read` | — | خروجی CSV پوش‌ها |
| `Irnoti::push()->analytics($id, $params)` | `GET /sdk-apps/{id}/analytics` | `broker.read` | — | تحلیل اپ |
| `Irnoti::push()->insights($id, $params)` | `GET /sdk-apps/{id}/insights` | `broker.read` | — | بینش رفتار کاربران |
| `Irnoti::push()->transports($id)` | `GET /sdk-apps/{id}/transports` | `broker.read` | — | وضعیت کانال‌های ارسال |
| `Irnoti::push()->setApns($id, $params)` | `PUT /sdk-apps/{id}/apns` | `broker.write` | — | تنظیم APNs مستقیم |
| `Irnoti::push()->deleteApns($id)` | `DELETE /sdk-apps/{id}/apns` | `broker.write` | — | حذف APNs |
| `Irnoti::push()->setWebpush($id, $params)` | `POST /sdk-apps/{id}/webpush` | `broker.write` | — | فعال‌سازی وب‌پوش |
| `Irnoti::push()->deleteWebpush($id)` | `DELETE /sdk-apps/{id}/webpush` | `broker.write` | — | حذف وب‌پوش |
| `Irnoti::push()->listAutomations($id)` | `GET /sdk-apps/{id}/automations` | `broker.read` | — | اتوماسیون‌های پوش |
| `Irnoti::push()->createAutomation($id, $params)` | `POST /sdk-apps/{id}/automations` | `broker.write` | — | ساخت اتوماسیون پوش |
| `Irnoti::push()->updateAutomation($id, $aid, $params)` | `PATCH /sdk-apps/{id}/automations/{aid}` | `broker.write` | — | ویرایش اتوماسیون |
| `Irnoti::push()->deleteAutomation($id, $aid)` | `DELETE /sdk-apps/{id}/automations/{aid}` | `broker.write` | — | حذف اتوماسیون |
| `Irnoti::push()->automationRuns($id, $aid)` | `GET /sdk-apps/{id}/automations/{aid}/runs` | `broker.read` | — | اجراهای اتوماسیون |
| `Irnoti::push()->listForms($id)` | `GET /sdk-apps/{id}/forms` | `broker.read` | — | فرم‌های اپ |
| `Irnoti::push()->createForm($id, $params)` | `POST /sdk-apps/{id}/forms` | `broker.write` | — | ساخت فرم |
| `Irnoti::push()->updateForm($id, $fid, $params)` | `PATCH /sdk-apps/{id}/forms/{fid}` | `broker.write` | — | ویرایش فرم |
| `Irnoti::push()->deleteForm($id, $fid)` | `DELETE /sdk-apps/{id}/forms/{fid}` | `broker.write` | — | حذف فرم |
| `Irnoti::push()->formStats($id, $fid, $params)` | `GET /sdk-apps/{id}/forms/{fid}/stats` | `broker.read` | — | آمار فرم |
| `Irnoti::push()->listFeeds($id)` | `GET /sdk-apps/{id}/feeds` | `broker.read` | — | فیدهای خودکار |
| `Irnoti::push()->createFeed($id, $params)` | `POST /sdk-apps/{id}/feeds` | `broker.write` | — | ساخت فید |
| `Irnoti::push()->updateFeed($id, $fid, $params)` | `PATCH /sdk-apps/{id}/feeds/{fid}` | `broker.write` | — | ویرایش فید |
| `Irnoti::push()->deleteFeed($id, $fid)` | `DELETE /sdk-apps/{id}/feeds/{fid}` | `broker.write` | — | حذف فید |
| `Irnoti::push()->checkFeed($id, $fid)` | `POST /sdk-apps/{id}/feeds/{fid}/check` | `broker.write` | — | بررسی فوری فید |

## voipRouting

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipRouting()->listRoutes()` | `GET /voip/routes` | `sms.read` | — | مسیر تماس شماره‌ها |
| `Irnoti::voipRouting()->putRoute($numberId, $params)` | `PUT /voip/routes/{numberId}` | `sms.send` | — | تنظیم مسیر یک شماره |
| `Irnoti::voipRouting()->deleteRoute($numberId)` | `DELETE /voip/routes/{numberId}` | `sms.send` | — | حذف مسیر شماره |
| `Irnoti::voipRouting()->routePreview($numberId, $params)` | `GET /voip/routes/{numberId}/preview` | `sms.read` | — | پیش‌نمایش مسیر در یک زمان |
| `Irnoti::voipRouting()->listGroups()` | `GET /voip/groups` | `sms.read` | — | گروه‌های زنگ |
| `Irnoti::voipRouting()->createGroup($params)` | `POST /voip/groups` | `sms.send` | — | ساخت گروه زنگ |
| `Irnoti::voipRouting()->updateGroup($id, $params)` | `PUT /voip/groups/{id}` | `sms.send` | — | ویرایش گروه زنگ |
| `Irnoti::voipRouting()->deleteGroup($id)` | `DELETE /voip/groups/{id}` | `sms.send` | — | حذف گروه زنگ |
| `Irnoti::voipRouting()->listIvrs()` | `GET /voip/ivrs` | `sms.read` | — | منوهای صوتی (IVR) |
| `Irnoti::voipRouting()->createIvr($params)` | `POST /voip/ivrs` | `sms.send` | — | ساخت IVR |
| `Irnoti::voipRouting()->updateIvr($id, $params)` | `PUT /voip/ivrs/{id}` | `sms.send` | — | ویرایش IVR |
| `Irnoti::voipRouting()->deleteIvr($id)` | `DELETE /voip/ivrs/{id}` | `sms.send` | — | حذف IVR |
| `Irnoti::voipRouting()->listTimeConditions()` | `GET /voip/time-conditions` | `sms.read` | — | شرط‌های زمانی |
| `Irnoti::voipRouting()->createTimeCondition($params)` | `POST /voip/time-conditions` | `sms.send` | — | ساخت شرط زمانی |
| `Irnoti::voipRouting()->updateTimeCondition($id, $params)` | `PUT /voip/time-conditions/{id}` | `sms.send` | — | ویرایش شرط زمانی |
| `Irnoti::voipRouting()->deleteTimeCondition($id)` | `DELETE /voip/time-conditions/{id}` | `sms.send` | — | حذف شرط زمانی |
| `Irnoti::voipRouting()->listExtensions()` | `GET /voip/extensions` | `sms.read` | — | شماره‌های داخلی |
| `Irnoti::voipRouting()->createExtension($params)` | `POST /voip/extensions` | `sms.send` | — | ساخت داخلی |
| `Irnoti::voipRouting()->updateExtension($id, $params)` | `PUT /voip/extensions/{id}` | `sms.send` | — | ویرایش داخلی |
| `Irnoti::voipRouting()->deleteExtension($id)` | `DELETE /voip/extensions/{id}` | `sms.send` | — | حذف داخلی |

## voipSip

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipSip()->list()` | `GET /voip/sip-accounts` | `sms.read` | — | حساب‌های SIP |
| `Irnoti::voipSip()->create($params)` | `POST /voip/sip-accounts` | `sms.send` | — | ساخت حساب SIP |
| `Irnoti::voipSip()->update($id, $params)` | `PATCH /voip/sip-accounts/{id}` | `sms.send` | — | تغییر داخلیِ حساب |
| `Irnoti::voipSip()->config($id)` | `GET /voip/sip-accounts/{id}/config` | `sms.read` | — | تنظیمات اتصال سافت‌فون |
| `Irnoti::voipSip()->credentials($id)` | `POST /voip/sip-accounts/{id}/credentials` | `sms.send` | — | دریافت اطلاعات ورود |
| `Irnoti::voipSip()->sync($id)` | `POST /voip/sip-accounts/{id}/sync` | `sms.send` | — | همگام‌سازی با مرکز تلفن |
| `Irnoti::voipSip()->rotate($id)` | `POST /voip/sip-accounts/{id}/rotate` | `sms.send` | — | چرخش رمز |
| `Irnoti::voipSip()->delete($id)` | `DELETE /voip/sip-accounts/{id}` | `sms.send` | — | حذف حساب SIP |
| `Irnoti::voipSip()->settings($id, $params)` | `PUT /voip/sip-accounts/{id}/settings` | `sms.send` | — | تنظیم حساب SIP |

## voipLive

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipLive()->hangup($id)` | `POST /voip/calls/{id}/hangup` | `sms.send` | — | قطع تماس |
| `Irnoti::voipLive()->hold($id, $params)` | `POST /voip/calls/{id}/hold` | `sms.send` | — | نگه‌داشتن تماس |
| `Irnoti::voipLive()->transfer($id, $params)` | `POST /voip/calls/{id}/transfer` | `sms.send` | — | انتقال تماس |
| `Irnoti::voipLive()->spy($id, $params)` | `POST /voip/calls/{id}/spy` | `sms.send` | — | شنود سرپرست |
| `Irnoti::voipLive()->listConferences()` | `GET /voip/conferences` | `sms.read` | — | کنفرانس‌ها |
| `Irnoti::voipLive()->createConference($params)` | `POST /voip/conferences` | `sms.send` | — | ساخت کنفرانس |
| `Irnoti::voipLive()->addParticipant($id, $params)` | `POST /voip/conferences/{id}/participants` | `sms.send` | — | افزودن شرکت‌کننده |
| `Irnoti::voipLive()->endConference($id)` | `POST /voip/conferences/{id}/end` | `sms.send` | — | پایان کنفرانس |

## voipCampaign

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipCampaign()->list()` | `GET /voip/campaigns` | `sms.read` | — | کمپین‌های تماس |
| `Irnoti::voipCampaign()->create($params)` | `POST /voip/campaigns` | `sms.send` | — | ساخت کمپین تماس |
| `Irnoti::voipCampaign()->get($id)` | `GET /voip/campaigns/{id}` | `sms.read` | — | جزئیات کمپین |
| `Irnoti::voipCampaign()->targets($id, $params)` | `GET /voip/campaigns/{id}/targets` | `sms.read` | — | مخاطبان کمپین |
| `Irnoti::voipCampaign()->results($id)` | `GET /voip/campaigns/{id}/results` | `sms.read` | — | نتایج کمپین |
| `Irnoti::voipCampaign()->start($id)` | `POST /voip/campaigns/{id}/start` | `sms.send` | — | شروع کمپین |
| `Irnoti::voipCampaign()->pause($id)` | `POST /voip/campaigns/{id}/pause` | `sms.send` | — | توقف کمپین |
| `Irnoti::voipCampaign()->cancel($id)` | `POST /voip/campaigns/{id}/cancel` | `sms.send` | — | لغو کمپین |
| `Irnoti::voipCampaign()->createVoiceConfirm($params)` | `POST /voice-confirm` | `sms.send` | — | تأیید تلفنی |
| `Irnoti::voipCampaign()->listVoiceConfirm()` | `GET /voice-confirm` | `sms.read` | — | فهرست تأییدهای تلفنی |
| `Irnoti::voipCampaign()->getVoiceConfirm($id)` | `GET /voice-confirm/{id}` | `sms.read` | — | نتیجهٔ تأیید تلفنی |
| `Irnoti::voipCampaign()->otpVoices()` | `GET /voip/otp-voices` | `sms.read` | — | صداهای کد تأیید صوتی |

## voipRecords

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipRecords()->list($params)` | `GET /voip/recordings` | `sms.read` | — | ضبط‌ها و پیام‌های صوتی |
| `Irnoti::voipRecords()->get($id)` | `GET /voip/recordings/{id}` | `sms.read` | — | جزئیات ضبط |
| `Irnoti::voipRecords()->link($id)` | `POST /voip/recordings/{id}/link` | `sms.read` | — | لینک موقت شنیدن |
| `Irnoti::voipRecords()->transcribe($id)` | `POST /voip/recordings/{id}/transcribe` | `sms.send` | — | رونویسی ضبط |
| `Irnoti::voipRecords()->delete($id)` | `DELETE /voip/recordings/{id}` | `sms.send` | — | حذف ضبط |

## voipReports

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipReports()->summary($params)` | `GET /voip/reports/summary` | `sms.read` | — | خلاصهٔ تماس‌ها |
| `Irnoti::voipReports()->calls($params)` | `GET /voip/reports/calls` | `sms.read` | — | گزارش تماس‌ها |
| `Irnoti::voipReports()->csv($params)` | `GET /voip/reports/calls.csv` | `sms.read` | — | خروجی CSV تماس‌ها |
| `Irnoti::voipReports()->listBlock()` | `GET /voip/blocklist` | `sms.read` | — | فهرست مسدودی |
| `Irnoti::voipReports()->addBlock($params)` | `POST /voip/blocklist` | `sms.send` | — | مسدود کردن شماره |
| `Irnoti::voipReports()->removeBlock($id)` | `DELETE /voip/blocklist/{id}` | `sms.send` | — | رفع مسدودی |
| `Irnoti::voipReports()->pricingMine()` | `GET /voip/pricing` | `sms.read` | — | تعرفهٔ VoIP حساب من |

## voipFlow

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipFlow()->list()` | `GET /voip/flows` | `sms.read` | — | بوم‌های مسیر تماس |
| `Irnoti::voipFlow()->get($numberId)` | `GET /voip/flows/{numberId}` | `sms.read` | — | بوم یک شماره |
| `Irnoti::voipFlow()->save($numberId, $params)` | `PUT /voip/flows/{numberId}` | `sms.send` | — | ذخیرهٔ پیش‌نویس بوم |
| `Irnoti::voipFlow()->delete($numberId)` | `DELETE /voip/flows/{numberId}` | `sms.send` | — | حذف بوم |
| `Irnoti::voipFlow()->publish($numberId, $params)` | `POST /voip/flows/{numberId}/publish` | `sms.send` | — | انتشار بوم |
| `Irnoti::voipFlow()->unpublish($numberId)` | `POST /voip/flows/{numberId}/unpublish` | `sms.send` | — | لغو انتشار |
| `Irnoti::voipFlow()->import($numberId)` | `POST /voip/flows/{numberId}/import` | `sms.send` | — | درون‌ریزی مسیر موجود به بوم |
| `Irnoti::voipFlow()->simulate($numberId, $params)` | `POST /voip/flows/{numberId}/simulate` | `sms.read` | — | شبیه‌سازی تماس روی بوم |
| `Irnoti::voipFlow()->check($params)` | `POST /voip/flows/check` | `sms.read` | — | اعتبارسنجی نمودار |
| `Irnoti::voipFlow()->layout($params)` | `POST /voip/flows/layout` | `sms.read` | — | چیدمان خودکار نمودار |
| `Irnoti::voipFlow()->ai($params)` | `POST /voip/flows/ai/draft` | `sms.send` | — | پیش‌نویس هوشمند بوم |

## voipNotify

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipNotify()->listSecrets()` | `GET /voip/notify/secrets` | `sms.read` | — | رمزهای امضای وب‌هوک |
| `Irnoti::voipNotify()->createSecret($params)` | `POST /voip/notify/secrets` | `sms.send` | — | ساخت رمز امضا |
| `Irnoti::voipNotify()->deleteSecret($id)` | `DELETE /voip/notify/secrets/{id}` | `sms.send` | — | حذف رمز امضا |
| `Irnoti::voipNotify()->notifyJobs()` | `GET /voip/notify/jobs` | `sms.read` | — | اعلان‌های اخیر |
| `Irnoti::voipNotify()->listDialActions()` | `GET /voip/dial-actions` | `sms.read` | — | کدهای شماره‌گیری |
| `Irnoti::voipNotify()->createDialAction($params)` | `POST /voip/dial-actions` | `sms.send` | — | ساخت کد شماره‌گیری |
| `Irnoti::voipNotify()->updateDialAction($id, $params)` | `PUT /voip/dial-actions/{id}` | `sms.send` | — | ویرایش کد شماره‌گیری |
| `Irnoti::voipNotify()->deleteDialAction($id)` | `DELETE /voip/dial-actions/{id}` | `sms.send` | — | حذف کد شماره‌گیری |

## voipWorkspaces

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `Irnoti::voipWorkspaces()->list()` | `GET /voip/workspaces` | `sms.read` | — | فهرست پروژه‌های VoIP |
| `Irnoti::voipWorkspaces()->create($params)` | `POST /voip/workspaces` | `sms.send` | — | ساخت پروژهٔ VoIP |
| `Irnoti::voipWorkspaces()->get($id)` | `GET /voip/workspaces/{id}` | `sms.read` | — | جزئیات پروژهٔ VoIP |
| `Irnoti::voipWorkspaces()->rename($id, $params)` | `PATCH /voip/workspaces/{id}` | `sms.send` | — | تغییر نام پروژهٔ VoIP |
| `Irnoti::voipWorkspaces()->delete($id)` | `DELETE /voip/workspaces/{id}` | `sms.send` | — | حذف پروژهٔ VoIP |
| `Irnoti::voipWorkspaces()->rotateAgent($id)` | `POST /voip/workspaces/{id}/agent/rotate` | `sms.send` | — | چرخش توکن عامل سانترال |
| `Irnoti::voipWorkspaces()->getServer($id)` | `GET /voip/workspaces/{id}/server` | `sms.read` | — | خواندن تنظیم سرور |
| `Irnoti::voipWorkspaces()->putServer($id, $params)` | `PUT /voip/workspaces/{id}/server` | `sms.send` | — | ذخیرهٔ تنظیم سرور |
| `Irnoti::voipWorkspaces()->attachNumber($id, $params)` | `POST /voip/workspaces/{id}/numbers` | `sms.send` | — | اتصال شمارهٔ خریداری‌شده |
| `Irnoti::voipWorkspaces()->detachNumber($id, $numberId)` | `DELETE /voip/workspaces/{id}/numbers/{numberId}` | `sms.send` | — | جدا کردن شماره از پروژه |
| `Irnoti::voipWorkspaces()->registerOwnNumbers($id, $params)` | `POST /voip/workspaces/{id}/own-numbers` | `sms.send` | — | ثبت شماره‌های خودتان |
| `Irnoti::voipWorkspaces()->createTrunk($id, $params)` | `POST /voip/workspaces/{id}/trunks` | `sms.send` | — | ساخت ترانک سفارشی |
| `Irnoti::voipWorkspaces()->trunkPlatform($id, $params)` | `POST /voip/workspaces/{id}/trunks/platform` | `sms.send` | — | ساخت ترانک روی شمارهٔ ما |
| `Irnoti::voipWorkspaces()->updateTrunk($id, $trunkId, $params)` | `PUT /voip/workspaces/{id}/trunks/{trunkId}` | `sms.send` | — | ویرایش ترانک |
| `Irnoti::voipWorkspaces()->loginTrunk($id, $trunkId)` | `POST /voip/workspaces/{id}/trunks/{trunkId}/login` | `sms.send` | — | ورود ترانک |
| `Irnoti::voipWorkspaces()->syncTrunk($id, $trunkId)` | `POST /voip/workspaces/{id}/trunks/{trunkId}/sync` | `sms.send` | — | همگام‌سازی ترانک |
| `Irnoti::voipWorkspaces()->checkTrunk($id)` | `POST /voip/workspaces/{id}/trunks/check` | `sms.read` | — | بررسی وضعیت ترانک‌ها |
| `Irnoti::voipWorkspaces()->deleteTrunk($id, $trunkId)` | `DELETE /voip/workspaces/{id}/trunks/{trunkId}` | `sms.send` | — | حذف ترانک |
