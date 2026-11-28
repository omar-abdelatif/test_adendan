@extends('frontend.layouts.master')
@section('title')
    {{ $member->name }}
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ route('site.search') }}">الإستعلامات</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $member->name }}</li>
@endsection
@section('kicker', 'دفع الإشتراك')
@section('heading')
    دفع الإشتراك او المتأخرات للعضو {{ $member->name }}
@endsection
@section('site')
    <section class="page-section">
        <div class="container">
            <div class="member-pay">
                <div class="member-pay__card">
                    <span class="lookup__icon"><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg></span>
                    <h2>{{ $member->name }}</h2>
                    @if ($member->member_id)
                        <p class="member-pay__id">رقم العضوية: <bdi class="num">{{ $member->member_id }}</bdi></p>
                    @endif
                    <div class="notice notice--warn"><p>المدفوعات في طور التجربة</p></div>
                    <p class="member-pay__text">الدفع أونلاين هيكون من تطبيق أدندان قريباً. لحد ما ينزل، تقدر تدفع في دار الجمعية أو تحوّل على حساب الجمعية في بنك القاهرة.</p>
                    <div class="account">
                        <span class="dot" style="background:#E2F0EC;color:#075D63"><svg class="icon" aria-hidden="true"><use href="#i-bank"/></svg></span>
                        <div><small>حساب بنك القاهرة</small><b><bdi dir="ltr" class="num" id="member-bank-account">00405010000670</bdi></b></div>
                        <button class="copy" type="button" data-copy="#member-bank-account" hidden>نسخ</button>
                    </div>
                    <div class="member-pay__actions">
                        <a class="btn btn--teal" href="{{ route('site.search') }}">
                            <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                            استعلم عن المستحقات
                        </a>
                        <a class="btn btn--ghost" href="tel:+20223902313">اتصل بالدار</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
