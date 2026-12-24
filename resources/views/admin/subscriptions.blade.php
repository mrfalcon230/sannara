<x-admin-shell title="الاشتراكات" active="subscriptions">
    <form method="POST" action="{{ route('admin.subscriptions.grant') }}" class="surface mb-4 flex flex-wrap items-end gap-2 rounded-2xl p-4">
        @csrf
        <div class="min-w-[200px] flex-1">
            <label class="field-label">إيميل المستخدم</label>
            <input name="email" type="email" dir="ltr" required class="field-input">
        </div>
        <div>
            <label class="field-label">الخطة</label>
            <select name="plan" class="field-input w-32">
                @foreach ($plans as $key => $plan)
                    @continue($key === 'free')
                    <option value="{{ $key }}">{{ $plan['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label">أيام</label>
            <input name="days" type="number" min="1" value="30" class="field-input w-20">
        </div>
        <button class="btn-primary h-[2.85rem] rounded-xl px-4 text-[13px]">امنح</button>
    </form>

    <div class="surface overflow-hidden rounded-2xl">
        <table class="w-full text-[12px]">
            <thead class="text-[10.5px] uppercase tracking-wide text-mist-600">
                <tr class="border-b border-white/[0.07]">
                    <th class="px-4 py-2.5 text-start font-medium">المستخدم</th>
                    <th class="px-4 py-2.5 text-start font-medium">الخطة</th>
                    <th class="px-4 py-2.5 text-start font-medium">الحالة</th>
                    <th class="px-4 py-2.5 text-start font-medium">المبلغ</th>
                    <th class="px-4 py-2.5 text-start font-medium">بينتهي</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($subscriptions as $subscription)
                    <tr class="data-row">
                        <td class="px-4 py-3">
                            <p class="text-mist-100">{{ $subscription->user?->name ?? '—' }}</p>
                            <p dir="ltr" class="text-start text-[10.5px] text-mist-600">{{ $subscription->user?->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-mist-300">{{ $subscription->plan }}</td>
                        <td class="px-4 py-3 text-mist-400">{{ $subscription->status }}</td>
                        <td dir="ltr" class="px-4 py-3 text-start text-mist-400">{{ number_format($subscription->price_cents / 100, 0) }} {{ $subscription->currency }}</td>
                        <td dir="ltr" class="px-4 py-3 text-start text-mist-500">{{ $subscription->ends_at?->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 text-end">
                            @if ($subscription->user)
                                <div class="flex items-center justify-end gap-1.5">
                                    <form method="POST" action="{{ route('admin.subscriptions.extend', $subscription->user) }}">
                                        @csrf <input type="hidden" name="days" value="30">
                                        <button class="btn-ghost rounded-lg px-2 py-1 text-[11px]">+٣٠ يوم</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.subscriptions.cancel', $subscription->user) }}">
                                        @csrf
                                        <button class="btn-ghost rounded-lg px-2 py-1 text-[11px]">إلغاء</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-mist-600">مفيش اشتراكات لسه.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $subscriptions->links() }}</div>
</x-admin-shell>
