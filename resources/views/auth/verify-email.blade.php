<x-auth-shell title="أكد إيميلك" subtitle="بعتنا لينك تأكيد على {{ auth()->user()->email }}. افتحه عشان تنزّل.">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn-primary flex h-11 w-full items-center justify-center rounded-xl text-[14px]">ابعت الإيميل تاني</button>
    </form>

    <p class="mt-4 text-center text-[12px] leading-relaxed text-mist-600">
        لو مش لاقيه، بص في الـspam. في التطوير المحلي الإيميلات بتتكتب في <span dir="ltr" class="font-mono text-mist-500">storage/logs/laravel.log</span>.
    </p>
</x-auth-shell>
