{{-- One news item as a card. Expects $item (App\Models\News). --}}
@php
    if ($item->category === 'عزاء') {
        $cover = asset('assets/frontend/images/bg/news/death/0205f1b1728e6eacf3e5935c553516b8.jpg');
    } elseif ($item->img) {
        $cover = asset('assets/images/news-imgs/'.$item->img);
    } else {
        $cover = asset('assets/site/img/og-cover.jpg');
    }
@endphp
<article class="news-card">
    <div class="news-card__media">
        <img src="{{ $cover }}" alt="" loading="lazy" decoding="async">
        <span class="news-card__tag">{{ $item->category }}</span>
    </div>
    <div class="news-card__body">
        <h3><a href="{{ route('site.single_news', $item->slug) }}">{{ $item->title }}</a></h3>
        <p class="news-card__meta">
            <span><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg><bdi class="num">{{ $item->created_at->format('Y-m-d') }}</bdi></span>
            <span><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>{{ $item->posted_by ?? 'Admin' }}</span>
        </p>
        <span class="news-card__more" aria-hidden="true">التفاصيل <svg class="icon"><use href="#i-left"/></svg></span>
    </div>
</article>
