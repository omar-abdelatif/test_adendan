<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="UTF-8">
        @vite('resources/js/app.js')
        <title>جمعية أدندان الخيرية | @yield('title')</title>
        <meta name="theme-color" content="#075D63">
        <meta name="author" content="جمعية أدندان الخيرية">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="description" content="جمعية أدندان الخيرية بالقاهرة منذ 1908، مشهرة برقم 568. تكافل وتراث وانتماء لأهل أدندان.">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="keywords" content="جميعة الرسالة, جمعية مصر الخير, جمعية الأورمان, جميعة أدندان الخيرية, أدندان">
        <meta property="og:locale" content="ar_EG">
        <meta property="og:site_name" content="جمعية أدندان الخيرية">
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2868032844853203" crossorigin="anonymous"></script>
        @yield('meta')
        <link rel="icon" href="{{ asset('assets/site/img/favicon.png') }}" type="image/png">
        <link rel="apple-touch-icon" href="{{ asset('assets/site/img/apple-touch-icon.png') }}">
        @include('frontend.layouts.assets.css')
    </head>
    <body class="site">
        <a class="skip-link" href="#main">تخطَّ إلى المحتوى</a>
        @include('frontend.layouts.components.icons')
        @include('frontend.layouts.components.header')
        <main id="main">
            @hasSection('heading')
                <section class="page-head" aria-labelledby="page-title">
                    <div class="container">
                        <nav aria-label="مسار الصفحة">
                            <ol class="breadcrumb">
                                @yield('breadcrumb-items')
                            </ol>
                        </nav>
                        @hasSection('kicker')
                            <span class="kicker">@yield('kicker')</span>
                        @endif
                        <h1 id="page-title">@yield('heading')</h1>
                        <div class="diamonds" aria-hidden="true"><i></i><i></i><i></i></div>
                        @hasSection('lead')
                            <p class="lead">@yield('lead')</p>
                        @endif
                    </div>
                </section>
                <div class="band" aria-hidden="true"></div>
            @endif
            @yield('site')
        </main>
        @include('frontend.layouts.components.footer')
        <script> $.ajaxSetup({ headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") } }); </script>
    </body>
</html>
