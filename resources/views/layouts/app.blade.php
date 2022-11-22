<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ isset($title) ? $title . ' | ': ''; }}信用金庫専用WEBページ</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zen+Maru+Gothic:wght@400;500;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.scss', 'resources/css/utility.scss', 'resources/js/app.js'])

    @if (Auth::guard('users')->check())
    <script>
        window.dataLayer = window.dataLayer || [];
        dataLayer.push({ 'user_id': '{{ Auth::guard('users')->user()->user_id }}'});
    </script>
    @endif
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-WGLF9C2');
    </script><!-- End Google Tag Manager -->
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript>
        <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WGLF9C2" height="0" width="0" style="display:none;visibility:hidden"></iframe>
    </noscript>
    <!-- End Google Tag Manager (noscript) -->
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
