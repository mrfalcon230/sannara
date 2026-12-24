<x-admin-shell title="التنزيلات" active="downloads">
    <div class="mb-4 flex flex-wrap gap-1.5 text-[11.5px]">
        @foreach (['' => 'الكل', 'queued' => 'في الطابور', 'downloading' => 'بيتنزّل', 'finished' => 'جاهز', 'failed' => 'فشل', 'canceled' => 'اتلغى'] as $key => $label)
            <a href="{{ route('admin.downloads', $key === '' ? [] : ['status' => $key]) }}"
               class="rounded-lg border px-2.5 py-1 {{ $status === $key ? 'border-brass-400/40 bg-brass-400/10 text-brass-300' : 'border-white/10 text-mist-400 hover:text-mist-100' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="surface overflow-hidden rounded-2xl">
        <table class="w-full text-[12px]">
            <thead class="text-[10.5px] uppercase tracking-wide text-mist-600">
                <tr class="border-b border-white/[0.07]">
                    <th class="px-4 py-2.5 text-start font-medium">الملف</th>
                    <th class="px-4 py-2.5 text-start font-medium">المستخدم</th>
                    <th class="px-4 py-2.5 text-start font-medium">الحالة</th>
                    <th class="px-4 py-2.5 text-start font-medium">التقدّم</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($downloads as $download)
                    <tr class="data-row">
                        <td class="max-w-[16rem] px-4 py-3">
                            <p class="truncate text-mist-200">{{ $download->title ?? $download->url }}</p>
                            <p dir="ltr" class="truncate text-start text-[10.5px] text-mist-600">{{ $download->format }}</p>
                        </td>
                        <td dir="ltr" class="px-4 py-3 text-start text-[11px] text-mist-500">{{ $download->user?->email ?? '—' }}</td>
                        <td class="px-4 py-3 text-mist-400">
                            {{ $download->status }}
                            @if ($download->error)
                                <p class="mt-0.5 max-w-[12rem] truncate text-[10px] text-red-300">{{ $download->error }}</p>
                            @endif
                        </td>
                        <td dir="ltr" class="px-4 py-3 text-start tabular-nums text-mist-500">{{ round($download->progress) }}%</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                @if (in_array($download->status, ['queued', 'downloading'], true))
                                    <form method="POST" action="{{ route('admin.downloads.cancel', $download->id) }}">
                                        @csrf
                                        <button class="btn-ghost rounded-lg px-2 py-1 text-[11px]">إلغاء</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.downloads.destroy', $download) }}">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg border border-red-400/25 bg-red-400/[0.08] px-2 py-1 text-[11px] text-red-300">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-mist-600">مفيش تنزيلات.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $downloads->links() }}</div>
</x-admin-shell>
