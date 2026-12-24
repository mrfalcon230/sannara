<x-layouts.app title="الأسعار · سنّارة">
    <div class="relative isolate min-h-screen overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="hero-glow absolute inset-x-0 top-0 h-[420px]"></div>
        </div>

        <x-site-header />

        <main class="mx-auto w-full max-w-3xl px-5 pb-24 pt-8 sm:px-8">
            <h1 class="text-center text-[28px] font-bold tracking-tight text-mist-50 sm:text-[34px]">خطة تناسب استخدامك</h1>
            <p class="mt-3 text-center text-[13.5px] text-mist-400">كل الحدود بتتحسب على السيرفر، والملفات بتتحذف بعد ٣٠ دقيقة في كل الخطط.</p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach ($plans as $key => $plan)
                    <div class="surface relative rounded-[24px] p-6 {{ $key === 'pro' ? 'border-brass-400/30' : '' }}">
                        @if ($key === 'pro')
                            <span class="absolute -top-2.5 start-6 rounded-full border border-brass-400/30 bg-ink-900 px-2.5 py-1 text-[10.5px] font-semibold text-brass-300">الأفضل</span>
                        @endif

                        <h2 class="text-[16px] font-bold text-mist-50">{{ $plan['label'] }}</h2>
                        <p class="mt-2 flex items-baseline gap-1.5">
                            <span dir="ltr" class="text-[30px] font-bold tracking-tight text-mist-50">{{ $plan['price_cents'] === 0 ? '0' : number_format($plan['price_cents'] / 100, 0) }}</span>
                            <span class="text-[12px] text-mist-500">{{ $plan['currency'] }} / شهر</span>
                        </p>

                        <ul class="mt-5 space-y-2.5 text-[13px] text-mist-300">
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M20 6 9 17l-5-5" /></svg>
                                {{ $plan['daily_downloads'] }} تنزيل في اليوم
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M20 6 9 17l-5-5" /></svg>
                                جودة لحد {{ $plan['max_height'] }}p
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 {{ $plan['priority'] ? 'text-teal-400' : 'text-mist-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M20 6 9 17l-5-5" /></svg>
                                {{ $plan['priority'] ? 'أولوية في الطابور' : 'طابور عادي' }}
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0 {{ $plan['ads'] ? 'text-mist-600' : 'text-teal-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M20 6 9 17l-5-5" /></svg>
                                {{ $plan['ads'] ? 'بإعلانات' : 'من غير إعلانات' }}
                            </li>
                        </ul>

                        <div class="mt-6">
                            @if ($current === $key)
                                <span class="flex h-11 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] text-[13px] text-mist-400">خطتك الحالية</span>
                            @elseif ($key === 'pro')
                                @auth
                                    <a href="{{ route('checkout.show', $key) }}" class="btn-primary flex h-11 items-center justify-center rounded-xl text-[13.5px]">اشترك</a>
                                @else
                                    <a href="{{ route('register') }}" class="btn-primary flex h-11 items-center justify-center rounded-xl text-[13.5px]">سجّل واشترك</a>
                                @endauth
                            @else
                                <a href="{{ route('register') }}" class="btn-primary flex h-11 items-center justify-center rounded-xl text-[13.5px]">ابدأ مجانًا</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </main>
    </div>
</x-layouts.app>
