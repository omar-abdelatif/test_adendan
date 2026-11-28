@extends('frontend.layouts.master')
@section('title')
    تفاصيل المناسبة
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('site.search') }}">الإستعلامات</a></li>
    <li class="breadcrumb-item active" aria-current="page">تفاصيل الفرح</li>
@endsection
@section('meta')
    <meta property="og:title" content="{{ $page->title }}">
    <meta property="og:description" content="{{ $page->details }}">
    <meta property="og:image" content="{{ asset('assets/images/weddings/'.$page->img) }}">
@endsection
@section('kicker', 'أفراح')
@section('heading')
    {{ $page->title }}
@endsection
@section('site')
    <section class="page-section">
        <div class="container">
            <article class="article article--{{ $page->img ? 'tall' : 'text' }}">
                @if ($page->img)
                    <figure class="article__cover">
                        <img src="{{ asset('assets/images/weddings/'.$page->img) }}" alt="{{ $page->title }}" loading="lazy">
                    </figure>
                @endif
                <div class="article__body">
                    <div class="prose"><p>{{ $page->details }}</p></div>
                    <div class="share">
                        <span class="share__label"><svg class="icon" aria-hidden="true"><use href="#i-share"/></svg>مشاركة</span>
                        {!! $socialShare !!}
                        <button class="share__copy" type="button" onclick="copyToClipboard()" aria-label="نسخ الرابط" title="نسخ الرابط">
                            <svg class="icon" aria-hidden="true"><use href="#i-copy"/></svg>
                        </button>
                    </div>
                </div>
            </article>
        </div>
    </section>
@endsection
