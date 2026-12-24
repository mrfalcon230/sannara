<x-admin-shell title="نظرة عامة" active="dashboard">
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ([
            ['تنزيلات النهارده', $stats['downloads_today']],
            ['آخر ١٤ يوم', $stats['downloads_window']],
            ['نسبة الفشل', $stats['failed_rate'].'%'],
            ['متوسط الزمن', $stats['avg_seconds'].' ث'],
            ['المستخدمين', $stats['users']],
            ['مشتركين مدفوعين', $stats['paid_users']],
            ['اشتراكات نشطة', $stats['active_subs']],
            ['شغّالين دلوقتي', $stats['running']],
        ] as [$label, $value])
            <div class="surface rounded-2xl p-4">
                <p class="text-[11px] text-mist-500">{{ $label }}</p>
                <p dir="ltr" class="mt-1.5 text-start text-[22px] font-bold tracking-tight text-mist-50">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid items-start gap-3 lg:grid-cols-2">
        <div class="surface rounded-2xl p-4">
            <div class="flex items-baseline justify-between">
                <h2 class="text-[13px] font-semibold text-mist-200">التنزيلات يوم بيوم</h2>
                <span class="text-[10.5px] text-mist-600">آخر ١٤ يوم · {{ $seriesTotal }} تنزيل</span>
            </div>
            <x-bar-chart :series="$series" :max="$seriesMax" :total="$seriesTotal" />
        </div>

        <div class="surface h-fit self-start rounded-2xl p-4">
            <h2 class="text-[13px] font-semibold text-mist-200">أكتر المواقع استخدامًا</h2>
            @if ($topHosts->isEmpty())
                <p class="mt-4 text-[12px] text-mist-600">مفيش بيانات لسه.</p>
            @else
                <ul class="mt-3 space-y-2">
                    @foreach ($topHosts as $host => $count)
                        <li class="flex items-center justify-between text-[12px]">
                            <span dir="ltr" class="truncate text-mist-300">{{ $host }}</span>
                            <span dir="ltr" class="tabular-nums text-mist-500">{{ $count }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="surface mt-4 overflow-hidden rounded-2xl">
        <h2 class="border-b border-white/[0.07] px-4 py-3 text-[13px] font-semibold text-mist-200">آخر التنزيلات</h2>
        <table class="w-full text-[12px]">
            <tbody>
                @foreach ($recent as $download)
                    <tr class="data-row">
                        <td class="max-w-[14rem] px-4 py-2.5">
                            <p class="truncate text-mist-200">{{ $download->title ?? $download->url }}</p>
                            <p dir="ltr" class="mt-0.5 truncate text-start text-[10.5px] text-mist-600">{{ $download->user?->email ?? '—' }}</p>
                        </td>
                        <td class="px-4 py-2.5 text-mist-500">{{ $download->status }}</td>
                        <td dir="ltr" class="px-4 py-2.5 text-start text-mist-600">{{ $download->created_at?->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin-shell>
