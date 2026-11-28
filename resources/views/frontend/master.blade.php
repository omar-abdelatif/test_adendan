@extends('frontend.layouts.master')
@section('title')
    الصفحة الرئيسية
@endsection
@section('meta')
    <meta property="og:url" content="https://adendan.com/">
    <meta property="og:type" content="website">
    <meta property="og:title" content="جمعية أدندان الخيرية — أهل أدندان دايماً مع بعض">
    <meta property="og:description" content="من 1908 وجمعية أدندان بيت لأهل البلد في القاهرة.">
    <meta property="og:image" content="{{ asset('assets/site/img/og-cover.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preload" as="image" href="{{ asset('assets/site/img/hero-900.jpg') }}" media="(max-width: 899px)">
    <link rel="preload" as="image" href="{{ asset('assets/site/img/hero-1600.jpg') }}" media="(min-width: 900px)">
@endsection
@section('site')
    @php
        // The home page shows the last month only; older news is on the news page.
        $recent = fn ($items) => $items->filter(fn ($item) => \Carbon\Carbon::parse($item->created_at)->diffInDays(\Carbon\Carbon::today()) <= 31);
        $newsTabs = [
            ['id' => 'general-tab', 'label' => 'أخبار عامة', 'icon' => 'news', 'items' => $recent($generalnews)],
            ['id' => 'culture-news', 'label' => 'ثقافية وفنية', 'icon' => 'book', 'items' => $recent($culturenews)],
            ['id' => 'funeral-tab', 'label' => 'عزاء', 'icon' => 'dome', 'items' => $recent($deathnews)],
            ['id' => 'wedding-tab', 'label' => 'أفراح', 'icon' => 'rings', 'items' => $recent($weddingnews)],
            ['id' => 'sports-tab', 'label' => 'رياضية', 'icon' => 'ball', 'items' => $recent($sportnews)],
        ];
        $latestNews = $recent($latest);
        $committees = \App\Modules\Content\Domain\CommitteeProfiles::all();
    @endphp

    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__media">
            <picture>
                <source media="(min-width: 900px)" srcset="{{ asset('assets/site/img/hero-1600.jpg') }}" width="1600" height="800">
                <img class="hero__art" src="{{ asset('assets/site/img/hero-900.jpg') }}" width="900" height="665" alt="رسمة لقرية نوبية على النيل بقبابها البيضا والنخيل والفلوكة" fetchpriority="high">
            </picture>
        </div>
        <div class="hero__text container">
            <div class="tris" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
            <h1 id="hero-title">أهل أدندان<br><em>دايماً مع بعض</em></h1>
            <p>من ١٩٠٨ وجمعية أدندان الخيرية بيت لأهل البلد في القاهرة: تكافل، وتراث، وانتماء.</p>
            <div class="hero__ctas">
                <a class="btn btn--teal" href="{{ route('site.search') }}">استعلم عن اشتراكك <svg class="icon" aria-hidden="true"><use href="#i-left"/></svg></a>
                <a class="btn btn--ghost" href="{{ route('site.about') }}">حكاية الجمعية</a>
            </div>
            <ul class="stats" aria-label="الجمعية في أرقام">
                <li><b class="num">١٩٠٨</b><span>سنة التأسيس</span></li>
                <li><b class="num">٥٦٨</b><span>رقم الإشهار</span></li>
                <li><b class="num">٨</b><span>لجان بتخدم أهلنا</span></li>
            </ul>
        </div>
    </section>

    @if ($latestNews->isNotEmpty())
        <section class="news-strip" aria-label="آخر الأخبار">
            <div class="bn-breaking-news" id="newsTicker2">
                <div class="bn-label">آخر الأخبار</div>
                <div class="bn-news">
                    <ul>
                        @foreach ($latestNews as $item)
                            <li><a href="{{ route('site.single_news', $item->slug) }}">{{ $item->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>
    @else
        <div class="band" aria-hidden="true"></div>
    @endif

    <section class="home-news" id="news" aria-labelledby="news-title">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="kicker">الأخبار</span>
                    <h2 id="news-title">أخبار البلد أول بأول</h2>
                    <div class="diamonds" aria-hidden="true"><i></i><i></i><i></i></div>
                </div>
                <a class="btn btn--ghost" href="{{ route('site.news') }}">كل الأخبار <svg class="icon" aria-hidden="true"><use href="#i-left"/></svg></a>
            </div>
            @include('frontend.partials.pill-tabs', ['tabs' => $newsTabs, 'label' => 'أقسام الأخبار'])
            <div class="tab-content">
                @foreach ($newsTabs as $tab)
                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $tab['id'] }}" role="tabpanel" aria-labelledby="{{ $tab['id'] }}-btn">
                        @if ($tab['items']->isNotEmpty())
                            <div class="news-grid">
                                @foreach ($tab['items'] as $item)
                                    @include('frontend.partials.news-card', ['item' => $item])
                                @endforeach
                            </div>
                            @if ($tab['items']->count() >= 8)
                                <div class="more-row"><a class="btn btn--teal" href="{{ route('site.news') }}">المزيد</a></div>
                            @endif
                        @else
                            @include('frontend.partials.empty', ['message' => 'لا توجد أخبار جديدة في هذا الشهر حاليا'])
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="app" id="app" aria-labelledby="app-title">
        <div class="container app__grid">
            <div>
                <span class="soon"><i aria-hidden="true"></i>على أندرويد وآيفون</span>
                <h2 id="app-title">قريباً..<br><em>تطبيق أدندان</em></h2>
                <div class="diamonds" aria-hidden="true"><i></i><i></i><i></i></div>
                <p class="lead">كل خدمات الجمعية في موبايلك: تابع اشتراكاتك وادفعها، وشوف تبرعاتك وإيصالاتك، ودوّر على حرفي من أهل البلد، من غير ما تروح الدار.</p>
                <ul class="features">
                    <li><span class="dot" style="background:#E2F0EC;color:#075D63"><svg class="icon" aria-hidden="true"><use href="#i-card"/></svg></span><div><h3>اشتراكاتك</h3><p>اعرف المستحق عليك وادفعه بالكارت أو المحفظة، وخد إيصالك.</p></div></li>
                    <li><span class="dot" style="background:#FBE7DF;color:#A9512F"><svg class="icon" aria-hidden="true"><use href="#i-heart"/></svg></span><div><h3>تبرعاتك</h3><p>اتبرع في ثواني وتابع سجل تبرعاتك وإيصالاتك.</p></div></li>
                    <li><span class="dot" style="background:#FAEFD5;color:#8A5A1E"><svg class="icon" aria-hidden="true"><use href="#i-tool"/></svg></span><div><h3>الحرفيين والخدمات</h3><p>نجارة وكهربا وسباكة ودهانات، من أهل البلد.</p></div></li>
                    <li><span class="dot" style="background:#E3EEF7;color:#245A8F"><svg class="icon" aria-hidden="true"><use href="#i-news"/></svg></span><div><h3>أخبار وأفراح وعزاء</h3><p>كل أخبار البلد ومناسباتها توصلك أول بأول.</p></div></li>
                </ul>
                <div class="stores">
                    <span class="store-badge" aria-disabled="true">
                        <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path d="M4 3l10 9-10 9z" fill="#38ACA7"/><path d="M4 3l13 7.5-3 1.5z" fill="#DCA349"/><path d="M4 21l13-7.5-3-1.5z" fill="#C5684D"/></svg>
                        <span><small>قريباً على</small><b>Google Play</b></span>
                    </span>
                    <span class="store-badge" aria-disabled="true">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="#fff" aria-hidden="true"><path d="M16.5 12.6c0-2.4 2-3.5 2-3.6-1.1-1.6-2.8-1.8-3.4-1.8-1.4-.1-2.8.9-3.5.9s-1.9-.9-3.1-.8c-1.6 0-3 .9-3.8 2.3-1.6 2.8-.4 7 1.2 9.3.8 1.1 1.7 2.4 2.9 2.3 1.2 0 1.6-.7 3-.7s1.8.7 3 .7 2-1.1 2.8-2.3c.9-1.3 1.2-2.5 1.2-2.6 0 0-2.3-.9-2.3-3.7zM14.2 5.6c.6-.8 1.1-1.9 1-3-.9 0-2.1.6-2.7 1.4-.6.7-1.1 1.8-1 2.9 1 .1 2.1-.5 2.7-1.3z"/></svg>
                        <span><small>قريباً على</small><b>App Store</b></span>
                    </span>
                </div>
                <p class="store-note">التطبيق هينزل قريباً على Google Play و App Store، وروابط التحميل هتتحط هنا.</p>
            </div>
            <div class="screens" aria-label="صور من التطبيق">
                <span class="soon-stamp" aria-hidden="true"><b>قريباً</b><small>تطبيق أدندان</small></span>
                <figure class="phone"><div class="phone__frame"><img src="{{ asset('assets/site/img/shot-home.jpg') }}" width="440" height="909" loading="lazy" decoding="async" alt="الشاشة الرئيسية في تطبيق أدندان"></div><figcaption>الرئيسية</figcaption></figure>
                <figure class="phone"><div class="phone__frame"><img src="{{ asset('assets/site/img/shot-dues.jpg') }}" width="440" height="942" loading="lazy" decoding="async" alt="شاشة الاشتراكات المستحقة"></div><figcaption>اشتراكاتك</figcaption></figure>
                <figure class="phone"><div class="phone__frame"><img src="{{ asset('assets/site/img/shot-craftsmen.jpg') }}" width="440" height="813" loading="lazy" decoding="async" alt="دليل الحرفيين"></div><figcaption>الحرفيين</figcaption></figure>
            </div>
        </div>
    </section>

    <section class="about" id="about" aria-labelledby="about-title">
        <div class="container about__grid">
            <div>
                <span class="kicker">حكايتنا</span>
                <h2 id="about-title">حكاية انتماء وعطاء<br>من ١٩٠٨</h2>
                <div class="diamonds" aria-hidden="true"><i></i><i></i><i></i></div>
                <p class="lead">اتأسست الجمعية في القاهرة يوم ٥ أكتوبر ١٩٠٨ (٢٠ شوال ١٣٢٤هـ)، على إيد ممثلين عن قبايل أدندان، علشان تلم شمل أهل البلد اللي جم القاهرة بعد بناء خزان أسوان، وتكون سند ليهم في الفرح والعزا والمرض.</p>
                <blockquote class="quote">
                    <p>«ما استحق أن يولد<br>من عاش لنفسه»</p>
                    <footer>شعار المؤسسين</footer>
                </blockquote>
                <a class="btn btn--ghost about__more" href="{{ route('site.about') }}">اقرأ الحكاية كاملة <svg class="icon" aria-hidden="true"><use href="#i-left"/></svg></a>
            </div>
            @include('frontend.partials.timeline')
        </div>
    </section>

    <section class="committees" id="committees" aria-labelledby="com-title">
        <div class="container">
            <div class="committees__head">
                <div>
                    <span class="kicker">لجان الجمعية</span>
                    <h2 id="com-title">٨ لجان بتشتغل لأهلنا</h2>
                </div>
                <p class="lead">كل لجنة ليها دور: من الكفالة وتكريم الإنسان، لحد الرحلات والرياضة والفن.</p>
            </div>
            <ol class="committee-list">
                @foreach ($committees as $name => $committee)
                    <li><span class="committee__num num">{{ str_replace(range(0, 9), ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'], $loop->iteration) }}</span><span class="committee__icon"><svg class="icon" aria-hidden="true"><use href="#i-{{ $committee['icon'] }}"/></svg></span><div><h3>{{ $name === 'لجنة تكريم الانسان' ? 'لجنة تكريم الإنسان' : $name }}</h3><p>{{ $committee['summary'] }}</p></div></li>
                @endforeach
            </ol>
            <div class="committees__more">
                <a class="btn btn--gold" href="{{ route('site.assossiation') }}">تفاصيل اللجان <svg class="icon" aria-hidden="true"><use href="#i-left"/></svg></a>
                <a class="btn btn--outline-light" href="{{ route('site.borders') }}">مجلس الإدارة</a>
            </div>
        </div>
    </section>
    <div class="band" aria-hidden="true"></div>

    <section class="donate" id="donate" aria-labelledby="donate-title">
        @include('frontend.partials.donate-box')
    </section>
@endsection
