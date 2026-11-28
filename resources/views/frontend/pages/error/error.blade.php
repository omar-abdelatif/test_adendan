@extends('frontend.layouts.master')
@section('title')
    الصفحة غير موجودة
@endsection
@section('site')
    <section class="page-section">
        <div class="container not-found">
            <span class="not-found__code num">404</span>
            <h1>الصفحة دي مش موجودة</h1>
            <div class="diamonds" aria-hidden="true"><i></i><i></i><i></i></div>
            <p class="lead">يمكن الرابط اتغير أو الصفحة اتشالت.</p>
            <a class="btn btn--teal" href="{{ route('site.index') }}">ارجع للرئيسية <svg class="icon" aria-hidden="true"><use href="#i-left"/></svg></a>
        </div>
    </section>
@endsection
