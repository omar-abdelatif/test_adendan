{{-- Site sections; rendered as the desktop bar and inside the mobile menu. --}}
@php
    $siteLinks = [
        ['route' => 'site.index', 'label' => 'الرئيسية'],
        ['route' => 'site.news', 'label' => 'الأخبار', 'also' => ['site.single_news']],
        ['route' => 'site.borders', 'label' => 'مجلس الإدارة'],
        ['route' => 'site.assossiation', 'label' => 'اللجان', 'also' => ['site.assossiation_details']],
        ['route' => 'site.workers', 'label' => 'حرف وخدمات'],
        ['route' => 'site.about', 'label' => 'حكايتنا'],
        ['route' => 'site.contact', 'label' => 'تواصل معنا'],
    ];
@endphp
@foreach ($siteLinks as $link)
    @php($current = request()->routeIs($link['route'], ...($link['also'] ?? [])))
    @if ($asList ?? false)
        <li><a href="{{ route($link['route']) }}" @if ($current) aria-current="page" @endif>{{ $link['label'] }}</a></li>
    @else
        <a href="{{ route($link['route']) }}" @if ($current) aria-current="page" @endif>{{ $link['label'] }}</a>
    @endif
@endforeach
