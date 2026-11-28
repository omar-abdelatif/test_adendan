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
@section('lead', 'أخبار الجمعية وأهل البلد أول بأول.')
@section('site')
    {{-- The site publishes general news only. --}}
    <section class="page-section">
        <div class="container">
            @if ($generalnewscount > 0)
                <div class="news-grid news-grid--4">
                    @foreach ($generalnews as $item)
                        @include('frontend.partials.news-card', ['item' => $item])
                    @endforeach
                </div>
                <div class="pager">
                    {{ $generalnews->links('vendor.pagination.bootstrap-5') }}
                </div>
            @else
                @include('frontend.partials.empty', ['message' => 'لا توجد أخبار حاليا'])
            @endif
        </div>
    </section>
@endsection
