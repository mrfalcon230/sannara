<div align="center">

# سنّارة

**ارمي اللينك في السنّارة.**

موقع تحميل فيديو عربي، مفتوح المصدر، بيشتغل على سيرفرك انت — بحسابات، وخطط، ولوحة إدارة.

[![tests](https://github.com/USERNAME/sannara/actions/workflows/tests.yml/badge.svg)](https://github.com/USERNAME/sannara/actions/workflows/tests.yml)
[![license: MIT](https://img.shields.io/badge/license-MIT-2ea44f.svg)](LICENSE)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-ff2d20.svg)](https://laravel.com)
[![yt-dlp](https://img.shields.io/badge/powered%20by-yt--dlp-f5c24a.svg)](https://github.com/yt-dlp/yt-dlp)

<img src="docs/screenshot.png" alt="صفحة سنّارة" width="880">

</div>

---

## ليه سنّارة؟

كل أدوات التحميل إما مواقع مليانة إعلانات ومتابعة، أو أدوات سطر أوامر للمطوّرين. سنّارة حاجة تالتة: واجهة عربية نضيفة الناس العادية تفهمها، وتقدر تشغّلها بنفسك وتكون مسؤول عن بياناتك انت بس.

- **تحميل بلينك واحد** — يوتيوب، فيسبوك، تيك توك، إنستجرام، X، ساوند كلاود، فيميو، وأي موقع يدعمه yt-dlp.
- **MP4 بجودة تختارها** (1080 / 720 / 480 / 360) أو **MP3** صوت بس.
- **تقدّم لايف** — النسبة والسرعة والوقت الباقي، وزرار إلغاء في أي لحظة.
- **حسابات** — تسجيل، دخول، استعادة كلمة سر، تأكيد إيميل، وصفحة «تنزيلاتي».
- **خطط وحدود** — مجانية ومدفوعة، والحدود بتتحسب على السيرفر مش في المتصفح.
- **لوحة إدارة** — كل إعداد قابل للتعديل من غير deploy، مع سجل تغييرات كامل.
- **إعلانات اختيارية** — مقفولة افتراضيًا: صفر ماركب وصفر طلبات لجوجل.
- **ملفات مؤقتة** — بتتحذف من السيرفر تلقائيًا بعد ٣٠ دقيقة افتراضيًا.

## التشغيل من الصفر

المتطلبات: PHP 8.3+ مع `mbstring` و `intl` و `zip` و `pdo_sqlite`، Composer، Node 22، [yt-dlp](https://github.com/yt-dlp/yt-dlp#installation)، و ffmpeg.

```bash
git clone https://github.com/USERNAME/sannara.git
cd sannara

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # لو هتستخدم SQLite
php artisan migrate

npm ci && npm run build

php artisan serve                   # http://localhost:8000
php artisan queue:work              # طرفية تانية — التنزيلات
php artisan schedule:work           # طرفية تالتة — الحذف والتجديد
```

أول أدمن: اعمل حساب من الموقع، وبعدين

```bash
php artisan sannara:make-admin you@example.com
```

وتلاقي لوحة الإدارة على `/admin`.

## التشغيل بـ Docker

> ⚠️ **ملفات الـDocker مكتوبة ومراجعة لكنها لم تُجرَّب على جهاز فيه Docker.** البيئة اللي اتطور فيها المشروع ماكانتش فيها Docker. لو `docker compose up` طلع فيه مشكلة، دي أول حاجة تتصلح.

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan key:generate
```

الـcompose فيه ٤ خدمات: `app` (ويب + migrate عند الإقلاع)، `worker` (طابور `high,default`)، `scheduler` (حذف الملفات + تجديد الاشتراكات)، و`redis`.

## الإعداد

`USERNAME` مؤقت في الريبو، مكانه ٤ مواضع:

| الملف | إيه اللي فيه |
| --- | --- |
| `README.md` | بادجات الـCI والترخيص |
| `resources/views/home.blade.php` | زرار GitHub، لينك `git clone`، الفوتر |
| `composer.json` | `name` و `homepage` |

```bash
grep -rn "USERNAME" README.md resources/ composer.json
```

## المتغيرات

| المتغير | الافتراضي | المعنى |
| --- | --- | --- |
| `SANNA_YTDLP_BINARY` | `yt-dlp` | مسار yt-dlp |
| `SANNA_FFMPEG_BINARY` | `ffmpeg` | مسار ffmpeg |
| `SANNA_MAX_DURATION_MINUTES` | `180` | أطول فيديو مقبول |
| `SANNA_MAX_FILESIZE_MB` | `2048` | أكبر ملف مسموح |
| `SANNA_MAX_CONCURRENT` | `4` | أقصى تنزيلات متزامنة على السيرفر |
| `SANNA_RETENTION_MINUTES` | `30` | مدة بقاء الملف |
| `SANNA_RATE_PROBE` | `20` | فحص لكل IP في الدقيقة |
| `SANNA_RATE_DOWNLOADS` | `10` | تنزيل لكل IP في الدقيقة |
| `SANNA_RATE_STATUS` | `240` | استعلام حالة لكل IP في الدقيقة |
| `SANNA_FREE_DAILY` / `SANNA_FREE_MAX_HEIGHT` | `3` / `720` | حدود الخطة المجانية |
| `SANNA_PRO_DAILY` / `SANNA_PRO_MAX_HEIGHT` | `50` / `1080` | حدود الخطة المدفوعة |
| `SANNA_PRO_PRICE_CENTS` | `4900` | سعر الخطة المدفوعة (قروش) |
| `SANNA_BLOCKED_DOMAINS` / `SANNA_ALLOWED_DOMAINS` | فاضي | قوائم المواقع |
| `ADSENSE_ENABLED` | `false` | تشغيل الإعلانات |

كل القيم دي **افتراضية**: اللوحة بتكتب فوقها في جدول `settings`، ولو الجدول فاضي أو الداتابيز وقعت الموقع بيرجع للافتراضي ويكمّل شغل.

## الـAPI

| المسار | الوظيفة |
| --- | --- |
| `POST /api/probe` | `{ "url": "..." }` → بيانات الفيديو + الصيغ المتاحة (بيعلّم الصيغ المقفولة على الخطة) |
| `POST /api/downloads` | `{ "url": "...", "format": "video-720" }` → يبدأ تنزيل (محتاج تسجيل دخول وإيميل مؤكد) |
| `GET /api/downloads/{id}` | الحالة، النسبة، السرعة، لينك الملف الموقّع |
| `DELETE /api/downloads/{id}` | إلغاء |

## كيف بيشتغل

```
app/
├── Services/YtDlp/         # غلاف حول yt-dlp: فحص + تنزيل + قراءة التقدّم
├── Downloads/              # حالة التنزيل كـDTO + مستودع
├── Jobs/DownloadMedia.php  # job التنزيل + حدّ التوازي
├── Billing/                # بوابة الدفع التجريبية + خدمة الاشتراكات
├── Settings/               # إعدادات اللوحة فوق الكونفيج
├── Http/Controllers/Api/   # probe / downloads
├── Http/Controllers/Admin/ # لوحة الإدارة
└── Support/                # UrlGuard (SSRF) + DomainGuard (قوائم المواقع)
```

١. المستخدم يحط لينك → `POST /api/probe` → yt-dlp يقرا الميتاداتا والصيغ من غير تنزيل.
٢. يختار جودة → `POST /api/downloads` → الخطة بتتفحص على السيرفر، والـjob بيتحط في الطابور.
٣. الـworker يشغّل yt-dlp ويقرا سطر التقدّم ويحدّث الحالة؛ الصفحة بتسأل كل ثانية تقريبًا.
٤. لما يخلص: لينك موقّع مؤقت **مربوط بصاحب التنزيل** (مستخدم تاني بياخده → 403)، والـscheduler بيحذف الملف بعد مدة الاحتفاظ.

## الأمان

- **ملكية الملف:** اللينك الموقّع فيه `user=` جوه التوقيع، والكونترولر بيتأكد إن المستخدم الحالي هو صاحب التنزيل. متغطي بـ٦ تيستات (مستخدم تاني، زائر، تلاعب في الباراميتر، قراءة حالة تنزيل غيرك، إلغاؤه، وقائمة تنزيلاتك).
- **SSRF:** اللينكات الداخلية (127.0.0.1 / 10.x / 192.168 / 169.254 metadata) بترفض قبل ما yt-dlp يشوفها.
- **الحدود:** يومية، جودة، وحجم ومدة — كلها على السيرفر.
- **الصلاحيات:** كل مسارات `/admin` محمية بـ`can:admin`، والزائر بيتحوّل للدخول، والمستخدم العادي ٤٠٣ (متغطي بتيست بيلف على كل الصفحات و٥ endpoints كتابة).
- **CSRF + rate limit على الدخول والتسجيل والفحص والتنزيل.**

## الاختبارات

```bash
php artisan test
```

**٧٤ تيست / ٢٤٥ assertion** — الاختبارات مش بتلمس الشبكة: `tests/Fixtures/fake-ytdlp.sh` بيقف مكان yt-dlp ويطلع نفس شكل المخرجات.

## الأداء (مقاس)

اختبار حمل حقيقي بـ Node على **vCPU واحدة** بـPHP built-in server (٤ workers) مع opcache وconfig/route/view cache:

| المسار | متزامن | RPS | p95 | أخطاء |
| --- | --- | --- | --- | --- |
| `/up` | 50 | 579 | 105ms | 0% |
| الرئيسية | 100 | 353 | 333ms | 0% |
| الرئيسية | 500 | 312 | 1.79s | 0% |
| الرئيسية | 1000 | 309 | 3.36s | 0% |
| تنزيلاتي | 100 | 173 | 667ms | 0% |
| تنزيلاتي | 500 | 163 | 3.31s | 0% |
| تنزيلاتي | 1000 | 163 | 6.28s | 0% |

**صفر أخطاء عند ١٠٠٠ متزامن.** السقف هنا هو البوكس (vCPU واحدة وdev server) مش التطبيق: رسم الصفحة نفسها 2.1ms. على سيرفر حقيقي مع php-fpm وnginx السقف أعلى، بس ده مش مقاس فمش هقول رقم.

## الاستخدام الشخصي والحقوق

- الموقع **مش بيستضيف محتوى ومش بيعرضه**، والملف بيتحذف من السيرفر بعد مدة قصيرة.
- نزّل بس المحتوى اللي عندك حق تنزّله، واحترم شروط كل موقع وحقوق أصحاب المحتوى.
- لو هتشغّل نسخة عامة، انت المسؤول عن المحتوى اللي بيتحمّل من خلالها.
- الدفع في النسخة دي **تجريبي (ساندبوكس)**: مفيش فلوس بتتحرك. لازم توصّل بوابة دفع حقيقية في `app/Billing/SandboxGateway.php` قبل أي استخدام تجاري.

## الترخيص

[MIT](LICENSE)

---

## English

**Sannara** is a self-hosted, Arabic-first video downloader built with Laravel 13, Blade, Tailwind 4 and Alpine.js, powered by [yt-dlp](https://github.com/yt-dlp/yt-dlp).

Paste a link, pick a quality (MP4 up to 1080p or MP3), watch live progress, download the file. It ships with accounts, a free and a paid plan with server-side limits, an admin panel where every limit is editable without a deploy, an audit log, and opt-in ad slots that render nothing until they are switched on.

**From zero:**

```bash
composer install && cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
npm ci && npm run build
php artisan serve & php artisan queue:work & php artisan schedule:work
php artisan sannara:make-admin you@example.com   # after registering
```

**Docker:** a `docker-compose.yml` with app + worker + scheduler + redis is included, but it has **not been run on a machine with Docker** — treat it as untested until you try it.

**Tests:** `php artisan test` — 74 tests, no network access; a fixture script stands in for yt-dlp.

**Security:** download links are temporary signed URLs bound to the owning account (another user gets 403), private/reserved addresses are refused before yt-dlp runs, limits are enforced server-side, and every `/admin` route requires an admin.

**Payments:** the gateway is a sandbox. No money moves. Replace `app/Billing/SandboxGateway.php` before commercial use.

**Personal use:** Sannara hosts no content and displays none. Download only what you have the right to download, and respect each site's terms and copyright law in your country.

**License:** MIT.
