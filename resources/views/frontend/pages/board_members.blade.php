@extends('frontend.layouts.master')
@section('title')
    مجلس الإداره
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">مجلس الإدارة</li>
@endsection
@section('kicker', 'مجلس الإدارة')
@section('heading', 'اللي شايلين الأمانة')
@section('site')
    @php
        $chairs = $boards->where('position', 'رئيس مجلس الإدارة');
        $members = $boards->where('position', 'عضو مجلس الإدارة');
        $officers = $boards->reject(fn ($b) => in_array($b->position, ['رئيس مجلس الإدارة', 'عضو مجلس الإدارة'], true));
        $photo = fn ($b) => asset('assets/images/border-photos/'.$b->img);
    @endphp
    <section class="board page-section">
        <div class="container">
            @if ($boards->isEmpty())
                @include('frontend.partials.empty', ['icon' => 'users', 'message' => 'لم يتم إضافة أعضاء مجلس الإدارة بعد'])
            @endif

            @if ($chairs->isNotEmpty() || $officers->isNotEmpty())
                <ul class="board-officers board-officers--page">
                    @foreach ($chairs as $member)
                        <li class="portrait portrait--chair"><span class="portrait__frame"><img src="{{ $photo($member) }}" width="320" height="360" loading="lazy" decoding="async" alt="{{ $member->name }}"></span><h3>أ/ {{ $member->name }}</h3><p>{{ $member->position }}</p></li>
                    @endforeach
                    @foreach ($officers as $member)
                        <li class="portrait"><span class="portrait__frame"><img src="{{ $photo($member) }}" width="320" height="360" loading="lazy" decoding="async" alt="{{ $member->name }}"></span><h3>أ/ {{ $member->name }}</h3><p>{{ $member->position }}</p></li>
                    @endforeach
                </ul>
            @endif

            @if ($members->isNotEmpty())
                <div class="board-members">
                    <h2 class="board-members__title">أعضاء المجلس</h2>
                    <ul>
                        @foreach ($members as $member)
                            <li><img src="{{ $photo($member) }}" width="320" height="360" loading="lazy" decoding="async" alt="{{ $member->name }}"><span>أ/ {{ $member->name }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>
@endsection
