@extends('frontend.layouts.master')
@section('title')
    لجان الجمعية
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">لجان الجمعية</li>
@endsection
@section('kicker', 'لجان الجمعية')
@section('heading', 'لجان بتشتغل لأهلنا')
@section('lead', 'كل لجنة ليها دور: من الكفالة وتكريم الإنسان، لحد الرحلات والرياضة والفن. اختار لجنة واعرف رسالتها وأهدافها.')
@section('site')
    <section class="committees committees--page">
        <div class="container">
            @if ($associations->isEmpty())
                @include('frontend.partials.empty', ['icon' => 'users', 'message' => 'لا توجد لجان مسجلة حاليا'])
            @else
                <ol class="committee-list">
                    @foreach ($associations as $association)
                        @php($profile = \App\Modules\Content\Domain\CommitteeProfiles::for($association->name))
                        <li>
                            <span class="committee__num num">{{ str_replace(range(0, 9), ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'], $loop->iteration) }}</span>
                            <span class="committee__icon"><svg class="icon" aria-hidden="true"><use href="#i-{{ $profile['icon'] ?? 'users' }}"/></svg></span>
                            <div>
                                <h2 class="committee__name"><a href="{{ route('site.assossiation_details', $association->id) }}">{{ $association->name }}</a></h2>
                                @if ($profile)
                                    <p>{{ $profile['summary'] }}</p>
                                @endif
                                @if ($association->boss)
                                    <p class="committee__boss">المشرف: {{ $association->boss }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>
@endsection
