<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'سنّارة — حمّل أي فيديو من أي موقع' }}</title>
    <meta name="description" content="{{ $description ?? 'سنّارة: موقع تحميل فيديو عربي مفتوح المصدر. الصق اللينك، اختار الجودة، وحمّل الفيديو أو الصوت. من غير إعلانات ولا تسجيل.' }}">
    <meta name="theme-color" content="#07080b">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'سنّارة — حمّل أي فيديو من أي موقع' }}">
    <meta property="og:description" content="{{ $description ?? 'الصق اللينك، اختار الجودة، وحمّل. مفتوح المصدر وself-hosted.' }}">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-950 text-mist-100">
    {{ $slot }}
</body>
</html>
