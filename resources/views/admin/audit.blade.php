<x-admin-shell title="سجل التغييرات" active="audit">
    <div class="surface overflow-hidden rounded-2xl">
        <table class="w-full text-[12px]">
            <thead class="text-[10.5px] uppercase tracking-wide text-mist-600">
                <tr class="border-b border-white/[0.07]">
                    <th class="px-4 py-2.5 text-start font-medium">الوقت</th>
                    <th class="px-4 py-2.5 text-start font-medium">الفاعل</th>
                    <th class="px-4 py-2.5 text-start font-medium">الإجراء</th>
                    <th class="px-4 py-2.5 text-start font-medium">قبل</th>
                    <th class="px-4 py-2.5 text-start font-medium">بعد</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr class="data-row">
                        <td dir="ltr" class="whitespace-nowrap px-4 py-2.5 text-start text-mist-500">{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                        <td dir="ltr" class="px-4 py-2.5 text-start text-[11px] text-mist-400">{{ $log->actor?->email ?? 'system' }}</td>
                        <td class="px-4 py-2.5">
                            <span dir="ltr" class="rounded-md border border-white/10 bg-white/[0.03] px-1.5 py-0.5 font-mono text-[10.5px] text-mist-300">{{ $log->action }}</span>
                            @if ($log->key)
                                <p dir="ltr" class="mt-0.5 text-start font-mono text-[10px] text-mist-600">{{ $log->key }}</p>
                            @endif
                        </td>
                        <td dir="ltr" class="max-w-[12rem] px-4 py-2.5 text-start font-mono text-[10.5px] text-mist-600"><span class="line-clamp-2">{{ $log->old_value }}</span></td>
                        <td dir="ltr" class="max-w-[12rem] px-4 py-2.5 text-start font-mono text-[10.5px] text-mist-300"><span class="line-clamp-2">{{ $log->new_value }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-mist-600">السجل فاضي.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $logs->links() }}</div>
</x-admin-shell>
