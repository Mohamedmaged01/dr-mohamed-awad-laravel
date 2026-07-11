<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'د. محمد عوض | استشاري النساء والتوليد والحقن المجهري' }}</title>
    <meta name="description" content="منصة متكاملة لعيادة الدكتور محمد عوض المتخصصة في النساء والتوليد، الحقن المجهري وأطفال الأنابيب، وجراحات المناظير. احجزي موعدك الآن.">
    <meta name="keywords" content="دكتور نساء وتوليد، حقن مجهري، أطفال أنابيب، جراحات مناظير، علاج العقم، متابعة الحمل، القاهرة">
    <meta property="og:title" content="د. محمد عوض | استشاري النساء والتوليد والحقن المجهري">
    <meta property="og:description" content="منصة متكاملة لعيادة الدكتور محمد عوض المتخصصة في النساء والتوليد، الحقن المجهري وأطفال الأنابيب، وجراحات المناظير.">
    <meta property="og:locale" content="ar_EG">
    <meta property="og:type" content="website">
    {{-- Dark-mode init before paint (port of Header's useEffect, without theme flash) --}}
    <script>
        (function () {
            var theme = localStorage.getItem('theme');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (theme === 'dark' || (!theme && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-cairo antialiased">
{{ $slot }}
</body>
</html>
