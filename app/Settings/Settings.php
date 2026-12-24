<?php

namespace App\Settings;

use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Admin-editable settings that sit on top of the config defaults.
 *
 * The config file stays the source of truth for a working install: if the
 * table is empty, missing, or the database is down, every read falls back to
 * config() and the site keeps working.
 */
final class Settings
{
    private const CACHE_KEY = 'sannara:settings';

    /** @var array<string, array{label: string, group: string, type: string, rules: string}> */
    public const EDITABLE = [
        'sannara.plans.free.daily_downloads' => ['label' => 'حد التنزيل اليومي — المجانية', 'group' => 'plans', 'type' => 'int', 'rules' => 'required|integer|min:0|max:1000'],
        'sannara.plans.free.max_height' => ['label' => 'أقصى جودة — المجانية', 'group' => 'plans', 'type' => 'int', 'rules' => 'required|integer|in:360,480,720,1080,2160'],
        'sannara.plans.pro.daily_downloads' => ['label' => 'حد التنزيل اليومي — المدفوعة', 'group' => 'plans', 'type' => 'int', 'rules' => 'required|integer|min:0|max:10000'],
        'sannara.plans.pro.max_height' => ['label' => 'أقصى جودة — المدفوعة', 'group' => 'plans', 'type' => 'int', 'rules' => 'required|integer|in:360,480,720,1080,2160'],
        'sannara.plans.pro.price_cents' => ['label' => 'سعر الخطة المدفوعة (بالقرش)', 'group' => 'plans', 'type' => 'int', 'rules' => 'required|integer|min:0|max:1000000'],
        'sannara.retention_minutes' => ['label' => 'مدة بقاء الملف (دقيقة)', 'group' => 'limits', 'type' => 'int', 'rules' => 'required|integer|min:1|max:10080'],
        'sannara.max_filesize_mb' => ['label' => 'أقصى حجم للملف (ميجا)', 'group' => 'limits', 'type' => 'int', 'rules' => 'required|integer|min:1|max:102400'],
        'sannara.max_duration_minutes' => ['label' => 'أقصى مدة للفيديو (دقيقة)', 'group' => 'limits', 'type' => 'int', 'rules' => 'required|integer|min:1|max:1440'],
        'sannara.max_concurrent_downloads' => ['label' => 'أقصى عدد تنزيلات متزامنة', 'group' => 'limits', 'type' => 'int', 'rules' => 'required|integer|min:1|max:200'],
        'sannara.rate_limits.probe' => ['label' => 'حد الفحص لكل IP في الدقيقة', 'group' => 'limits', 'type' => 'int', 'rules' => 'required|integer|min:1|max:10000'],
        'sannara.rate_limits.downloads' => ['label' => 'حد التنزيل لكل IP في الدقيقة', 'group' => 'limits', 'type' => 'int', 'rules' => 'required|integer|min:1|max:10000'],
        'sannara.rate_limits.status' => ['label' => 'حد استعلام الحالة لكل IP في الدقيقة', 'group' => 'limits', 'type' => 'int', 'rules' => 'required|integer|min:1|max:100000'],
        'sannara.ads.enabled' => ['label' => 'تشغيل الإعلانات', 'group' => 'ads', 'type' => 'bool', 'rules' => 'boolean'],
        'sannara.ads.client' => ['label' => 'معرّف AdSense (ca-pub-...)', 'group' => 'ads', 'type' => 'string', 'rules' => 'nullable|string|max:64'],
        'sannara.ads.slots.home-below' => ['label' => 'سلوت أسفل الصفحة الرئيسية', 'group' => 'ads', 'type' => 'string', 'rules' => 'nullable|string|max:64'],
        'sannara.ads.slots.downloads-side' => ['label' => 'سلوت صفحة تنزيلاتي', 'group' => 'ads', 'type' => 'string', 'rules' => 'nullable|string|max:64'],
        'sannara.domains.blocked' => ['label' => 'مواقع ممنوعة (سطر لكل دومين)', 'group' => 'domains', 'type' => 'lines', 'rules' => 'nullable|string|max:20000'],
        'sannara.domains.allowed' => ['label' => 'مواقع مسموحة بس (سطر لكل دومين، فاضي = الكل)', 'group' => 'domains', 'type' => 'lines', 'rules' => 'nullable|string|max:20000'],
    ];

    /**
     * @return array<string, mixed>
     */
    private function overrides(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 60, fn () => Setting::query()->pluck('value', 'key')->all());
        } catch (\Throwable) {
            return [];
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $overrides = $this->overrides();

        if (array_key_exists($key, $overrides)) {
            return $this->cast($key, $overrides[$key]);
        }

        return config($key, $default);
    }

    public function bool(string $key): bool
    {
        return (bool) $this->get($key, false);
    }

    public function int(string $key, int $default = 0): int
    {
        return (int) ($this->get($key) ?? $default);
    }

    /**
     * @return array<int, string>
     */
    public function lines(string $key): array
    {
        $value = (string) ($this->get($key) ?? '');

        return array_values(array_filter(array_map(
            fn (string $line) => strtolower(trim($line)),
            preg_split('/\R/', $value) ?: [],
        )));
    }

    /**
     * @param  array<string, mixed>  $values
     *
     * @throws ValidationException
     */
    public function put(array $values, ?int $actorId = null, ?string $ip = null): void
    {
        $prepared = [];
        $errors = [];

        // Validate every field before writing any of them, and report all the
        // problems at once instead of stopping at the first bad one.
        foreach ($values as $key => $value) {
            if (! array_key_exists($key, self::EDITABLE)) {
                continue;
            }

            if (($value === null || $value === '') && self::EDITABLE[$key]['type'] === 'int') {
                continue;
            }

            $normalized = $this->normalize($key, $value);

            try {
                Validator::make(['value' => $normalized], ['value' => self::EDITABLE[$key]['rules']])->validate();
            } catch (ValidationException $exception) {
                $errors[str_replace('.', '_', $key)] = $exception->validator->errors()->first('value');

                continue;
            }

            $prepared[$key] = $normalized;
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        foreach ($prepared as $key => $normalized) {
            $old = $this->get($key);

            if ((string) $old === (string) $normalized) {
                continue;
            }

            Setting::query()->updateOrCreate(['key' => $key], ['value' => $normalized]);

            AuditLog::query()->create([
                'actor_id' => $actorId,
                'action' => 'settings.update',
                'subject_type' => Setting::class,
                'subject_id' => $key,
                'key' => $key,
                'old_value' => is_scalar($old) ? (string) $old : json_encode($old),
                'new_value' => (string) $normalized,
                'ip' => $ip,
                'created_at' => Carbon::now(),
            ]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function normalize(string $key, mixed $value): mixed
    {
        return match (self::EDITABLE[$key]['type']) {
            'bool' => $value === '1' || $value === 1 || $value === true || $value === 'true' ? '1' : '0',
            'int' => (int) $value,
            'lines' => trim((string) $value),
            default => $value === null ? null : trim((string) $value),
        };
    }

    private function cast(string $key, ?string $value): mixed
    {
        return match (self::EDITABLE[$key]['type'] ?? 'string') {
            'bool' => $value === '1',
            'int' => (int) $value,
            default => $value,
        };
    }
}
