<x-auth-shell title="تسجيل الدخول" subtitle="ادخل عشان تكمل تنزيلاتك وتشوف تاريخك.">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="field-label">الإيميل</label>
            <input id="email" name="email" type="email" dir="ltr" value="{{ old('email') }}" required autofocus autocomplete="username" class="field-input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <div class="flex items-baseline justify-between">
                <label for="password" class="field-label">كلمة السر</label>
                <a href="{{ route('password.request') }}" class="mb-1 text-[11.5px] text-mist-500 transition hover:text-brass-300">نسيتها؟</a>
            </div>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="field-input">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-[12.5px] text-mist-400">
            <input type="checkbox" name="remember" value="1" class="h-3.5 w-3.5 rounded border-white/20 bg-white/5">
            افتكرني
        </label>

        <button type="submit" class="btn-primary flex h-11 w-full items-center justify-center rounded-xl text-[14px]">دخول</button>
    </form>

    <x-slot:footer>
        معندكش حساب؟
        <a href="{{ route('register') }}" class="font-medium text-brass-300 transition hover:text-brass-400">اعمل حساب</a>
    </x-slot:footer>
</x-auth-shell>
