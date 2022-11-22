<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @if (Auth::guard('users')->check())
        <title>{{ isset($title) ? $title . ' | ': ''; }} {{ Auth::guard('users')->user()->bank_name }}</title>
    @endif
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@400;500;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.scss', 'resources/css/utility.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app">
        <div class="SITE-wrapper">
            <header class="SITE-header">
                <div class="SITE-header-container">
                    <div class="SITE-header-identity">
                        <a href="{{ $bank_code ? route('index', ['bankCode' => $bank_code]) : '' }}"><img src="/static_assets/images/identity.png" alt="" class="img-responsive"></a>
                    </div>
                </div>
            </header>
            <main>
                {{ $slot }}
            </main>
            <footer class="SITE-footer">
                <p class="SITE-footer-copyright">Copyright(C)2023 Shinkin Hosho Kikin All Rights Reserved.</p>
            </footer>
            <button class="component-scrollup-button" data-scroll="smooth"><img src="/static_assets/images/page_top.svg" alt="" srcset="" class="img-responsive"></button>
        </div>
    </div>
</body>

</html>
