<header class="site-header">
    <div class="container">
        <a class="brand" href="{{ route('site.index') }}" aria-label="جمعية أدندان الخيرية، الرئيسية">
            <img src="{{ asset('assets/site/img/logo.jpg') }}" width="48" height="52" alt="">
            <span><b>جمعية أدندان الخيرية</b><small>منذ ١٩٠٨ · مشهرة برقم ٥٦٨</small></span>
        </a>
        <nav class="nav" aria-label="أقسام الموقع">
            @include('frontend.layouts.components.navigation')
        </nav>
        @auth
            <a class="header-dash" href="{{ route('home') }}" target="_blank" aria-label="لوحة التحكم" title="لوحة التحكم">
                <svg class="icon" aria-hidden="true"><use href="#i-dash"/></svg>
            </a>
        @endauth
        <a class="btn btn--teal header-cta" href="{{ route('site.search') }}">
            <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
            الإستعلامات
        </a>
        <details class="menu">
            <summary aria-label="القائمة"><svg class="icon"><use href="#i-menu"/></svg></summary>
            <ul>
                @include('frontend.layouts.components.navigation', ['asList' => true])
                @auth
                    <li><a href="{{ route('home') }}" target="_blank">لوحة التحكم</a></li>
                @endauth
                <li><a href="{{ route('site.search') }}">الإستعلامات</a></li>
            </ul>
        </details>
    </div>
</header>
