<div align="center">

# سنّارة

**ارمي اللينك في السنّارة.**

موقع تحميل فيديو عربي، مفتوح المصدر، بيشتغل على سيرفرك انت.

[![tests](https://github.com/USERNAME/sannara/actions/workflows/tests.yml/badge.svg)](https://github.com/USERNAME/sannara/actions/workflows/tests.yml)
[![license: MIT](https://img.shields.io/badge/license-MIT-2ea44f.svg)](LICENSE)
[![Laravel 13](https://img.shields.io/badge/Laravel-13-ff2d20.svg)](https://laravel.com)
[![yt-dlp](https://img.shields.io/badge/powered%20by-yt--dlp-f5c24a.svg)](https://github.com/yt-dlp/yt-dlp)

<img src="docs/screenshot.png" alt="صفحة سنّارة" width="880">

</div>

---

## ليه سنّارة؟

كل أدوات التحميل الحالية إما مواقع مليانة إعلانات ومتابعة، أو أدوات سطر أوامر للمطوّرين. سنّارة حاجة تالتة: واجهة عربية نضيفة، الناس العادية تفهمها، وتقدر تشغّلها بنفسك على سيرفر بـ ٥ دولار وتكون مسؤول عن بياناتك انت بس.

- **بدون حساب** — مفيش تسجيل دخول، مفيش داتابيز مستخدمين، مفيش تتبّع.
- **كل اللي yt-dlp بيدعمه** — يوتيوب، فيسبوك، تيك توك، إنستجرام، X، ساوند كلاود، فيميو، وأكتر من ١٨٠٠ موقع.
- **MP4 بجودة تختارها** (1080 / 720 / 480 / 360) أو **MP3** صوت بس.
- **تقدّم لايف** — النسبة والسرعة والوقت الباقي، وزرار إلغاء في أي لحظة.
- **الملفات بتتحذف لوحدها** — بعد ٣٠ دقيقة افتراضيًا (قابل للتغيير).
- **حدود أمان** — rate limit لكل IP، حد للمدة والحجم، ورفض اللينكات الداخلية.
- **RTL من الأول** — مش ترجمة لواجهة إنجليزي.

## الإعداد

الريبو فيه اسم مستخدم GitHub مؤقت (`USERNAME`) لازم يتبدّل قبل النشر. مكانه في ٤ مواضع بس:

| الملف | إيه اللي فيه |
| --- | --- |
| `README.md` | بادجات الـCI والترخيص في أول الملف |
| `resources/views/home.blade.php` | زرار GitHub في الهيدر، ولينك `git clone` في قسم «شغّله عندك»، ولينك الفوتر |
| `composer.json` | `name` و `homepage` (اختياري) |

بحث سريع: `grep -rn "USERNAME" README.md resources/`

## التشغيل السريع (Docker)

```bash
git clone https://github.com/USERNAME/sannara.git
cd sannara
cp .env.example .env
docker compose up -d --build
```

بعد أول تشغيل، اعمل مفتاح التطبيق:

```bash
docker compose exec app php artisan key:generate
```

افتح `http://localhost:8000`.

الـcompose بيقوم بـ٤ خدمات:

| الخدمة | وظيفتها |
| --- | --- |
| `app` | الويب (Laravel) |
| `worker` | بيشغّل تنزيلات yt-dlp في الخلفية |
| `scheduler` | بيمسح الملفات القديمة كل دقيقة |
| `redis` | الـqueue والـcache |

## التشغيل بدون Docker

المتطلبات: PHP 8.3+ مع `mbstring` و `intl` و `zip` و `pdo_sqlite`، Composer، Node 22، [yt-dlp](https://github.com/yt-dlp/yt-dlp#installation)، و ffmpeg.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate          # جدول الـqueue لو استخدمت QUEUE_CONNECTION=database
npm install && npm run build

php artisan serve            # الطرفية الأولى
php artisan queue:work       # الطرفية التانية
php artisan schedule:work    # الطرفية التالتة (حذف الملفات القديمة)
```

## المتغيرات

كلها في `config/sannara.php` وقابلة للتغيير من `.env`:

| المتغير | الافتراضي | المعنى |
| --- | --- | --- |
| `SANNA_YTDLP_BINARY` | `yt-dlp` | مسار yt-dlp (أو wrapper script) |
| `SANNA_FFMPEG_BINARY` | `ffmpeg` | مسار ffmpeg (مطلوب لدمج الفيديو والصوت وللـMP3) |
| `SANNA_MAX_DURATION_MINUTES` | `180` | أطول فيديو مقبول |
| `SANNA_MAX_FILESIZE_MB` | `2048` | أكبر ملف مسموح |
| `SANNA_RETENTION_MINUTES` | `30` | بعد كام دقيقة يتحذف الملف من السيرفر |
| `SANNA_RATE_PROBE` | `20` | فحص لينك لكل IP في الدقيقة |
| `SANNA_RATE_DOWNLOADS` | `10` | تنزيل لكل IP في الدقيقة |
| `SANNA_RATE_STATUS` | `240` | استعلام حالة لكل IP في الدقيقة |

## الـAPI

الموقع بيستخدم نفس الـAPI اللي تقدر تبنيه عليه:

| المسار | الوظيفة |
| --- | --- |
| `POST /api/probe` | `{ "url": "..." }` → بيانات الفيديو + الصيغ المتاحة |
| `POST /api/downloads` | `{ "url": "...", "format": "video-720" }` → يبدأ تنزيل |
| `GET /api/downloads/{id}` | الحالة، النسبة، السرعة، لينك الملف |
| `DELETE /api/downloads/{id}` | إلغاء |

الصيغ المتاحة: `video-1080`, `video-720`, `video-480`, `video-360`, `video-best`, `audio-mp3`.

## كيف بيشتغل

```
app/
├── Services/YtDlp/        # غلاف حول yt-dlp: فحص + تنزيل + قراءة التقدّم
│   ├── YtDlp.php
│   └── FormatCatalog.php  # تحويل صيغ yt-dlp لجودات مفهومة
├── Downloads/             # حالة التنزيل في الـcache (بدون داتابيز)
├── Jobs/DownloadMedia.php # الـjob اللي بيشغّل التنزيل في الخلفية
├── Http/Controllers/Api/  # probe / downloads
├── Support/UrlGuard.php   # رفض اللينكات الداخلية قبل ما yt-dlp يشوفها
└── Console/Commands/PruneDownloads.php
```

١. المستخدم بيحط لينك → `POST /api/probe` → yt-dlp بيقرا الميتاداتا والصيغ (من غير تنزيل).
٢. يختار جودة → `POST /api/downloads` → الحالة بتتخزن في الـcache و`DownloadMedia` بيتحط في الـqueue.
٣. الـworker بيشغّل yt-dlp وبيقرا سطر التقدّم ويحدّث الحالة؛ الصفحة بتسأل كل ثانية تقريبًا.
٤. لما يخلص، الملف بيتقدّم بلينك موقّع مؤقت، والـscheduler بيمسحه بعد مدة الاحتفاظ.

## الاختبارات

```bash
php artisan test
```

الاختبارات مش بتلمس الشبكة: فيه `tests/Fixtures/fake-ytdlp.sh` بيقف مكان yt-dlp ويرجّع نفس شكل المخرجات، فالـCI بيشتغل من غير ما ينزّل فيديو حقيقي.

## الاستخدام الشخصي والحقوق

سنّارة أداة، والمسؤولية على اللي بيستخدمها.

- الموقع **مش بيستضيف محتوى ومش بيعرضه**. هو بيوصّل لينك بس، والملف بيتحذف من السيرفر بعد مدة قصيرة.
- نزّل بس المحتوى اللي عندك حق تنزّله: محتواك انت، محتوى بترخيص مفتوح، أو محتوى مسموح بيه قانونًا في بلدك.
- احترم شروط استخدام كل موقع وحقوق أصحاب المحتوى. تحميل محتوى محمي بحقوق النشر من غير إذن ممكن يكون مخالف للقانون في بلدك.
- لو هتشغّل نسخة عامة، انت المسؤول عن المحتوى اللي بيتحمّل من خلالها.

## الترخيص

[MIT](LICENSE) — استخدمه وعدّله ووزّعه بحرية.

---

## English

**Sannara** is a self-hosted, Arabic-first video downloader built with Laravel 13, Blade, Tailwind 4 and Alpine.js, powered by [yt-dlp](https://github.com/yt-dlp/yt-dlp).

Paste a link, pick a quality (MP4 up to 1080p or MP3), watch live progress, download the file. No accounts, no ads, no tracking, no database of users — download state lives in the cache and files are deleted automatically after 30 minutes by default.

```bash
git clone https://github.com/USERNAME/sannara.git
cd sannara && cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan key:generate
```

Then open `http://localhost:8000`.

**Requirements without Docker:** PHP 8.3+, Composer, Node 22, yt-dlp, ffmpeg.

**Tests:** `php artisan test` — the suite never touches the network; a fixture script stands in for yt-dlp.

**Personal use:** Sannara hosts no content and displays none. Download only what you have the right to download, and respect each site's terms and copyright law in your country. If you run a public instance, you are responsible for what gets downloaded through it.

**License:** MIT.
