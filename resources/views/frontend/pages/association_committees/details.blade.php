@extends('frontend.layouts.master')
@section('title')
    تفاصيل اللجنة
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('site.assossiation') }}">لجان الجمعية</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $association->name }}</li>
@endsection
@section('kicker', 'لجان الجمعية')
@section('heading')
    عن {{ $association->name }}
@endsection
@if ($association->boss)
    @section('lead', 'المشرف: '.$association->boss)
@endif
@section('site')
    @php($profile = \App\Modules\Content\Domain\CommitteeProfiles::for($association->name))
    <section class="page-section">
        <div class="container">
            @if ($profile)
                <div class="committee-detail">
                    <article class="info-card info-card--wide">
                        <span class="info-card__icon"><svg class="icon" aria-hidden="true"><use href="#i-{{ $profile['icon'] }}"/></svg></span>
                        <h2>نبذة عن اللجنة</h2>
                        <p>{{ $profile['about'] }}</p>
                    </article>
                    <article class="info-card">
                        <span class="kicker">الرسالة والأهداف</span>
                        <p>{{ $profile['mission'] }}</p>
                        <ul class="checks">
                            @foreach ($profile['goals'] as $goal)
                                <li>{{ $goal }}</li>
                            @endforeach
                        </ul>
                    </article>
                    <article class="info-card">
                        <span class="kicker">الرؤية والمهام</span>
                        <p>{{ $profile['vision'] }}</p>
                        <ul class="checks">
                            @foreach ($profile['tasks'] as $task)
                                <li>{{ $task }}</li>
                            @endforeach
                        </ul>
                    </article>
                </div>
            @else
                @include('frontend.partials.empty', ['icon' => 'users', 'message' => 'لم يتم إضافة تفاصيل هذه اللجنة بعد'])
            @endif
            <div class="more-row">
                <a class="btn btn--ghost" href="{{ route('site.assossiation') }}">كل اللجان</a>
            </div>
        </div>
    </section>
@endsection
