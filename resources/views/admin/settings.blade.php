<x-admin-shell title="الإعدادات" active="settings">
    <p class="mb-4 max-w-2xl text-[12px] leading-relaxed text-mist-500">
        القيم الافتراضية في <span dir="ltr" class="font-mono text-mist-400">config/sannara.php</span>. أي تعديل هنا بيتكتب في الداتابيز وياخد الأولوية.
        لو الداتابيز وقعت، الموقع بيرجع للقيم الافتراضية ويكمل شغل.
    </p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
        @csrf @method('PUT')

        @foreach (['plans' => 'الخطط والحدود', 'limits' => 'حدود التشغيل', 'domains' => 'المواقع', 'ads' => 'الإعلانات'] as $group => $groupLabel)
            <div class="surface rounded-2xl p-4">
                <h2 class="text-[13px] font-semibold text-mist-200">{{ $groupLabel }}</h2>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach ($fields as $key => $field)
                        @continue($field['group'] !== $group)
                        <div>
                            <label class="field-label" for="{{ str_replace('.', '_', $key) }}">{{ $field['label'] }}</label>
                            @if ($field['type'] === 'bool')
                                <select id="{{ str_replace('.', '_', $key) }}" name="{{ str_replace('.', '_', $key) }}" class="field-input">
                                    <option value="1" @selected((bool) $values[$key])>مفعّل</option>
                                    <option value="0" @selected(! (bool) $values[$key])>مقفول</option>
                                </select>
                            @elseif ($field['type'] === 'lines')
                                <textarea id="{{ str_replace('.', '_', $key) }}" name="{{ str_replace('.', '_', $key) }}" rows="4" dir="ltr" class="field-input h-auto py-2 font-mono text-[11.5px]">{{ $values[$key] }}</textarea>
                            @else
                                <input id="{{ str_replace('.', '_', $key) }}" name="{{ str_replace('.', '_', $key) }}" value="{{ $values[$key] }}"
                                       dir="{{ $field['type'] === 'int' ? 'ltr' : 'auto' }}" class="field-input">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <button type="submit" class="btn-primary flex h-11 items-center justify-center rounded-xl px-6 text-[13.5px]">احفظ التغييرات</button>
    </form>
</x-admin-shell>
