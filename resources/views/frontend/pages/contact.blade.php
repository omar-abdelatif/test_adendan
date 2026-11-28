@extends('frontend.layouts.master')
@section('title')
    تواصل معنا
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">تواصل معنا</li>
@endsection
@section('kicker', 'تواصل معنا')
@section('heading', 'بيتك مفتوح دايماً')
@section('lead', 'كلّمنا في الدار، أو ابعتلنا على البريد، أو تعالى زورنا في عابدين.')
@section('site')
    <section class="contact page-section">
        <div class="container">
            <ul class="contact-grid">
                <li><span class="dot"><svg class="icon" aria-hidden="true"><use href="#i-phone"/></svg></span><div><small>تليفون الدار</small><a href="tel:+20223902313"><bdi dir="ltr" class="num">02 23902313</bdi></a></div></li>
                <li><span class="dot"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg></span><div><small>العنوان</small><a href="https://www.google.com/maps/search/?api=1&amp;query=15+El+Menoufy+St+Abdeen+Cairo" rel="noopener" target="_blank">١٥ شارع المنوفي، عابدين، القاهرة</a></div></li>
                <li><span class="dot"><svg class="icon" aria-hidden="true"><use href="#i-mail"/></svg></span><div><small>البريد</small><a class="email" href="mailto:adandanassociation568@gmail.com"><bdi dir="ltr">adandanassociation568@gmail.com</bdi></a></div></li>
            </ul>
            <div class="socials" aria-label="حسابات التواصل">
                <a href="https://www.facebook.com/adandanassociation568" rel="noopener" target="_blank" aria-label="فيسبوك"><svg class="icon"><use href="#i-fb"/></svg></a>
            </div>
            <div class="map-card">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d215.86814938664767!2d31.246650203376216!3d30.04000230844055!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145840b0bd0e4da7%3A0x43d5514857e5b2d0!2z2KzZhdi52YrYqSDYo9iv2YbYr9in2YYg2KfZhNiu2YrYsdmK2Kk!5e0!3m2!1sen!2seg!4v1704356713991!5m2!1sen!2seg" title="موقع دار الجمعية على الخريطة" width="100%" height="460" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
@endsection
