<x-auth-shell title="كلمة سر جديدة" subtitle="اختار كلمة سر جديدة لحسابك.">
    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="field-label">الإيميل</label>
            <input id="email" name="email" type="email" dir="ltr" value="{{ old('email', $email) }}" required class="field-input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="field-label">كلمة السر الجديدة</label>
            <input id="password" name="password" type="password" required class="field-input">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="field-label">كلمة السر تاني</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="field-input">
        </div>

        <button type="submit" class="btn-primary flex h-11 w-full items-center justify-center rounded-xl text-[14px]">غيّر كلمة السر</button>
    </form>
</x-auth-shell>
