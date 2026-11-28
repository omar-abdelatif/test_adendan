@extends('frontend.layouts.master')
@section('title')
    كل الأخبار
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">كل الأخبار</li>
@endsection
@section('kicker', 'الأخبار')
@section('heading', 'كل أخبار البلد')
@section('lead', 'الأخبار العامة والثقافية، والأفراح والعزاء، وأخبار الرياضة.')
@section('site')
    @php
        $newsTabs = [
            ['id' => 'general-tab', 'key' => 'generalnews', 'label' => 'أخبار عامة', 'icon' => 'news', 'items' => $generalnews, 'count' => $generalnewscount],
            ['id' => 'culture-news', 'key' => 'culturenews', 'label' => 'ثقافية وفنية', 'icon' => 'book', 'items' => $culturenews, 'count' => $culturenewscount],
            ['id' => 'funeral-tab', 'key' => 'deathnews', 'label' => 'عزاء', 'icon' => 'dome', 'items' => $deathnews, 'count' => $deathnewscount],
            ['id' => 'wedding-tab', 'key' => 'weddingnews', 'label' => 'أفراح', 'icon' => 'rings', 'items' => $weddingnews, 'count' => $weddingnewscount],
            ['id' => 'sports-tab', 'key' => 'sportnews', 'label' => 'رياضية', 'icon' => 'ball', 'items' => $sportnews, 'count' => $sportnewscount],
        ];
        // Each category pages on its own query key; open the tab whose page was asked for.
        $active = collect($newsTabs)->first(fn ($tab) => request()->has($tab['key'].'_page'))['id'] ?? 'general-tab';
    @endphp
    <section class="page-section">
        <div class="container">
            @include('frontend.partials.pill-tabs', ['tabs' => $newsTabs, 'active' => $active, 'label' => 'أقسام الأخبار'])
            <div class="tab-content">
                @foreach ($newsTabs as $tab)
                    <div class="tab-pane fade {{ $tab['id'] === $active ? 'show active' : '' }}" id="{{ $tab['id'] }}" role="tabpanel" aria-labelledby="{{ $tab['id'] }}-btn">
                        @if ($tab['count'] > 0)
                            <div class="news-grid news-grid--4">
                                @foreach ($tab['items'] as $item)
                                    @include('frontend.partials.news-card', ['item' => $item])
                                @endforeach
                            </div>
                            <div class="pager">
                                {{ $tab['items']->fragment($tab['id'])->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        @else
                            @include('frontend.partials.empty', ['message' => 'لا توجد أخبار في هذا القسم حاليا'])
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
