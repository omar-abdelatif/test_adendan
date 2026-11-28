@extends('frontend.layouts.master')
@section('title')
    تفاصيل خبر {{ $news->title }}
@endsection
@section('meta')
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($news->category === 'عزاء')
        <meta property="og:image" content="{{ asset('assets/frontend/images/bg/news/death/download.jpeg') }}">
    @else
        <meta property="og:image" content="{{ asset('assets/images/news-imgs/'.$news->img) }}">
    @endif
    <meta property="og:title" content="{{ $news->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($news->description), 160) }}">
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('site.news') }}">الأخبار</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($news->title, 60) }}</li>
@endsection
@section('kicker')
    {{ $news->category }}
@endsection
@section('heading')
    {{ $news->title }}
@endsection
@section('site')
    @php
        $isCondolence = $news->category === 'عزاء';
        if ($isCondolence) {
            $cover = asset('assets/frontend/images/bg/news/death/download.jpeg');
        } elseif ($news->img) {
            $cover = asset('assets/images/news-imgs/'.$news->img);
        } else {
            $cover = null;
        }
        $shape = $news->is_landscape ? 'wide' : 'tall';
    @endphp
    <section class="page-section">
        <div class="container">
            <article class="article article--{{ $cover ? $shape : 'text' }}">
                @if ($cover)
                    <figure class="article__cover">
                        <img src="{{ $cover }}" alt="{{ $news->title }}" loading="lazy">
                    </figure>
                @endif
                <div class="article__body">
                    <p class="article__meta">
                        <span><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><bdi class="num">{{ $news->created_at->format('Y-m-d') }}</bdi></span>
                        <span><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>{{ $news->posted_by ?? 'Admin' }}</span>
                    </p>
                    <div class="prose">
                        {!! $news->description !!}
                    </div>
                    <div class="share">
                        <span class="share__label"><svg class="icon" aria-hidden="true"><use href="#i-share"/></svg>مشاركة</span>
                        {!! $socialShare !!}
                        <button class="share__copy" type="button" onclick="copyToClipboard()" aria-label="نسخ رابط الخبر" title="نسخ الرابط">
                            <svg class="icon" aria-hidden="true"><use href="#i-copy"/></svg>
                        </button>
                    </div>
                </div>
            </article>

            @unless ($isCondolence)
                <section class="media-block" aria-labelledby="media-title">
                    <div class="section-head section-head--center">
                        <div>
                            <span class="kicker">ميديا الخبر</span>
                            <h2 id="media-title">صور وفيديوهات</h2>
                        </div>
                    </div>
                    @include('frontend.partials.pill-tabs', [
                        'tabs' => [
                            ['id' => 'images-tab', 'label' => 'الصور', 'icon' => 'image', 'count' => $countThumbsImgs],
                            ['id' => 'videos-news', 'label' => 'الفيديوهات', 'icon' => 'play', 'count' => $countVideos],
                        ],
                        'label' => 'ميديا الخبر',
                    ])
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="images-tab" role="tabpanel" aria-labelledby="images-tab-btn">
                            @if ($countThumbsImgs < 1)
                                @include('frontend.partials.empty', ['icon' => 'image', 'message' => 'لا يوجد صور لهذا الخبر'])
                            @else
                                <div class="gallery">
                                    @foreach ($thumbsImgs as $thumb)
                                        <button type="button" class="gallery__item" data-bs-toggle="modal" data-bs-target="#show_thumbs_{{ $thumb->id }}" aria-label="تكبير الصورة {{ $loop->iteration }}">
                                            <img src="{{ asset('assets/images/news-imgs/news-thumbnails/'.$thumb->thumbnail) }}" alt="" loading="lazy">
                                        </button>
                                        <div class="modal fade" id="show_thumbs_{{ $thumb->id }}" tabindex="-1" aria-label="الصورة {{ $loop->iteration }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h3 class="modal-title">الصورة {{ $loop->iteration }} من {{ $countThumbsImgs }}</h3>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <img src="{{ asset('assets/images/news-imgs/news-thumbnails/'.$thumb->thumbnail) }}" class="w-100" alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="tab-pane fade" id="videos-news" role="tabpanel" aria-labelledby="videos-news-btn">
                            @if ($countVideos > 0)
                                <div class="videos">
                                    @foreach ($videoLinks as $video)
                                        <div class="videos__item">
                                            <iframe src="https://www.youtube.com/embed/{{ $video }}" title="فيديو {{ $loop->iteration }}" frameborder="0" allow="encrypted-media; gyroscope;" allowfullscreen loading="lazy"></iframe>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                @include('frontend.partials.empty', ['icon' => 'play', 'message' => 'لا توجد فيديوهات في هذه المناسبة'])
                            @endif
                        </div>
                    </div>
                </section>
            @endunless
        </div>
    </section>
@endsection
