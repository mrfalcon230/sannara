<x-admin-shell title="المستخدمين" active="users">
    <form method="GET" class="mb-4 flex gap-2">
        <input name="q" value="{{ $search }}" placeholder="ابحث بالاسم أو الإيميل" class="field-input max-w-xs">
        <button class="btn-ghost rounded-xl px-4 text-[12.5px]">بحث</button>
    </form>

    <div class="surface overflow-hidden rounded-2xl">
        <table class="w-full text-[12px]">
            <thead class="text-[10.5px] uppercase tracking-wide text-mist-600">
                <tr class="border-b border-white/[0.07]">
                    <th class="px-4 py-2.5 text-start font-medium">المستخدم</th>
                    <th class="px-4 py-2.5 text-start font-medium">الخطة</th>
                    <th class="px-4 py-2.5 text-start font-medium">تنزيلات</th>
                    <th class="px-4 py-2.5 text-start font-medium">الحالة</th>
                    <th class="px-4 py-2.5"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="data-row align-top">
                        <td class="px-4 py-3">
                            <p class="text-mist-100">{{ $user->name }}</p>
                            <p dir="ltr" class="text-start text-[10.5px] text-mist-600">{{ $user->email }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <select name="plan" class="rounded-lg border border-white/10 bg-ink-850 px-2 py-1 text-[11.5px] text-mist-200">
                                    @foreach (config('sannara.plans') as $key => $plan)
                                        <option value="{{ $key }}" @selected($user->plan === $key)>{{ $plan['label'] }}</option>
                                    @endforeach
                                </select>
                                <input name="days" type="number" min="1" value="30" class="w-14 rounded-lg border border-white/10 bg-ink-850 px-2 py-1 text-[11.5px] text-mist-200">
                                <button class="btn-ghost rounded-lg px-2 py-1 text-[11px]">حفظ</button>
                            </form>
                            <p class="mt-1 text-[10.5px] text-mist-600">
                                {{ $user->subscription_ends_at ? 'لحد '.$user->subscription_ends_at->format('Y-m-d') : 'بدون اشتراك' }}
                            </p>
                        </td>
                        <td dir="ltr" class="px-4 py-3 text-start tabular-nums text-mist-400">{{ $user->downloads_count }}</td>
                        <td class="px-4 py-3">
                            @if ($user->is_blocked)
                                <span class="rounded-md border border-red-400/25 bg-red-400/[0.08] px-1.5 py-0.5 text-[10.5px] text-red-300">موقوف</span>
                            @else
                                <span class="rounded-md border border-teal-400/25 bg-teal-400/[0.08] px-1.5 py-0.5 text-[10.5px] text-teal-400">شغّال</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                <form method="POST" action="{{ route('admin.users.block', $user) }}">
                                    @csrf
                                    <button class="btn-ghost rounded-lg px-2 py-1 text-[11px]">{{ $user->is_blocked ? 'إرجاع' : 'إيقاف' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('حذف الحساب نهائيًا؟')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg border border-red-400/25 bg-red-400/[0.08] px-2 py-1 text-[11px] text-red-300">حذف</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
</x-admin-shell>
