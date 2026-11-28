@extends('frontend.layouts.master')
@section('title')
    التبرعات
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">التبرعات</li>
@endsection
@section('kicker', 'تبرّع')
@section('heading', 'الخير بيكبر بينا')
@section('site')
    @if ($errors->any())
        <div class="container">
            @foreach ($errors->all() as $error)
                <div class="notice notice--error" id="error"><p>{{ $error }}</p></div>
            @endforeach
        </div>
    @endif
    <section class="donate page-section">
        @include('frontend.partials.donate-box')
    </section>
@endsection
