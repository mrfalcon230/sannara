<x-auth-shell title="الدفع" subtitle="دفع تجريبي (ساندبوكس) — مفيش فلوس بتتحرك، ولا كارت بيتحفظ.">
    <div class="rounded-xl border border-white/[0.08] bg-white/[0.02] p-4">
        <div class="flex items-baseline justify-between">
            <span class="text-[13px] text-mist-300">خطة {{ $config['label'] }}</span>
            <span dir="ltr" class="text-[16px] font-semibold text-mist-50">{{ number_format($config['price_cents'] / 100, 0) }} {{ $config['currency'] }}</span>
        </div>
        <p class="mt-1.5 text-[11.5px] text-mist-500">شهر واحد · {{ $config['daily_downloads'] }} تنزيل في اليوم · جودة لحد {{ $config['max_height'] }}p</p>
    </div>

    <form method="POST" action="{{ route('checkout.store', $plan) }}" class="mt-4">
        @csrf
        <button type="submit" class="btn-primary flex h-11 w-full items-center justify-center rounded-xl text-[14px]">ادفع دلوقتي (تجريبي)</button>
    </form>

    <p class="mt-4 text-[11px] leading-relaxed text-mist-600">
        التجديد تلقائي كل ٣٠ يوم. تقدر تلغي في أي وقت والاشتراك بيفضل شغّال لحد آخر يوم دفعته.
    </p>
</x-auth-shell>
