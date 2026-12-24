<x-auth-shell title="حساب جديد" subtitle="٣ تنزيلات في اليوم مجانًا، وجودة لحد 720p.">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="field-label">الاسم</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="field-input">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="field-label">الإيميل</label>
            <input id="email" name="email" type="email" dir="ltr" value="{{ old('email') }}" required autocomplete="username" class="field-input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="field-label">كلمة السر</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="field-input">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="field-label">كلمة السر تاني</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="field-input">
        </div>

        <button type="submit" class="btn-primary flex h-11 w-full items-center justify-center rounded-xl text-[14px]">اعمل الحساب</button>
    </form>

    <x-slot:footer>
        عندك حساب؟
        <a href="{{ route('login') }}" class="font-medium text-brass-300 transition hover:text-brass-400">ادخل</a>
    </x-slot:footer>
</x-auth-shell>
