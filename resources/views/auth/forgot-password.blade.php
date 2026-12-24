<x-auth-shell title="استعادة كلمة السر" subtitle="اكتب إيميلك وهنبعتلك لينك تغيّر بيه كلمة السر.">
    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="field-label">الإيميل</label>
            <input id="email" name="email" type="email" dir="ltr" value="{{ old('email') }}" required autofocus class="field-input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary flex h-11 w-full items-center justify-center rounded-xl text-[14px]">ابعت اللينك</button>
    </form>

    <x-slot:footer>
        <a href="{{ route('login') }}" class="font-medium text-brass-300 transition hover:text-brass-400">رجوع للدخول</a>
    </x-slot:footer>
</x-auth-shell>
