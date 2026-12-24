<x-layouts.app title="تنزيلاتي · سنّارة">
    <div class="relative isolate min-h-screen overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="hero-glow absolute inset-x-0 top-0 h-[380px]"></div>
        </div>

        <x-site-header />

        <main class="mx-auto w-full max-w-4xl px-5 pb-24 pt-6 sm:px-8">
            @php($user = auth()->user())
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-[24px] font-bold tracking-tight text-mist-50">تنزيلاتي</h1>
                    <p class="mt-1.5 text-[13px] text-mist-500">
                        خطة <span class="text-mist-200">{{ $user->planLimits()['label'] }}</span>
                        · باقي لك <span class="text-brass-300">{{ $user->remainingDownloadsToday() }}</span> من {{ $user->dailyDownloadLimit() }} النهارده
                        · جودة لحد <span class="text-mist-200">{{ $user->maxHeight() }}p</span>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="btn-primary flex h-10 items-center rounded-xl px-4 text-[13px]">تنزيل جديد</a>
                    @if ($user->currentPlan() === 'free')
                        <a href="{{ route('pricing') }}" class="btn-ghost flex h-10 items-center rounded-xl px-4 text-[13px]">ترقية</a>
                    @endif
                </div>
            </div>

            @if ($items->isEmpty())
                <div class="surface mt-8 rounded-[24px] px-6 py-14 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl border border-white/10 bg-white/[0.03] text-mist-500">
                        <x-hook class="h-6 w-6" />
                    </span>
                    <p class="mt-4 text-[14px] font-medium text-mist-200">لسه مفيش تنزيلات</p>
                    <p class="mt-1.5 text-[12.5px] text-mist-500">ارمي أول لينك في السنّارة وهتلاقيه هنا.</p>
                </div>
            @else
                <div class="surface mt-8 overflow-hidden rounded-[24px]">
                    <table class="w-full text-start text-[12.5px]">
                        <thead class="text-[11px] uppercase tracking-wide text-mist-600">
                            <tr class="border-b border-white/[0.07]">
                                <th class="px-4 py-3 text-start font-medium">الملف</th>
                                <th class="hidden px-4 py-3 text-start font-medium sm:table-cell">الصيغة</th>
                                <th class="px-4 py-3 text-start font-medium">الحالة</th>
                                <th class="hidden px-4 py-3 text-start font-medium sm:table-cell">التاريخ</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr class="data-row">
                                    <td class="max-w-[16rem] px-4 py-3">
                                        <p class="truncate text-mist-100">{{ $item['title'] ?? $item['filename'] ?? $item['id'] }}</p>
                                        <p dir="ltr" class="mt-0.5 text-start text-[11px] text-mist-600">{{ $item['size_label'] ?? '—' }}</p>
                                    </td>
                                    <td class="hidden px-4 py-3 text-mist-400 sm:table-cell">{{ $item['status'] === 'finished' ? strtoupper(pathinfo($item['filename'] ?? '', PATHINFO_EXTENSION) ?: '—') : '—' }}</td>
                                    <td class="px-4 py-3">
                                        <span @class([
                                            'rounded-md border px-1.5 py-0.5 text-[11px]',
                                                'border-teal-400/25 bg-teal-400/[0.08] text-teal-400' => $item['status'] === 'finished',
                                                'border-brass-400/25 bg-brass-400/[0.08] text-brass-300' => in_array($item['status'], ['queued', 'downloading'], true),
                                                'border-red-400/25 bg-red-400/[0.08] text-red-300' => $item['status'] === 'failed',
                                                'border-white/10 bg-white/[0.03] text-mist-400' => in_array($item['status'], ['canceled', 'expired'], true),
                                            ])">
                                            {{ ['finished' => 'جاهز', 'queued' => 'في الطابور', 'downloading' => 'بيتنزّل', 'failed' => 'فشل', 'canceled' => 'اتلغى'][$item['status']] ?? $item['status'] }}
                                        </span>
                                    </td>
                                    <td class="hidden px-4 py-3 text-mist-500 sm:table-cell">{{ $item['created_at']?->diffForHumans() }}</td>
                                    <td class="px-4 py-3 text-end">
                                        @if ($item['download_url'])
                                            <a href="{{ $item['download_url'] }}" class="btn-ghost rounded-lg px-2.5 py-1 text-[11.5px]">نزّل</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $downloads->links() }}</div>
            @endif
        </main>
    </div>
</x-layouts.app>
