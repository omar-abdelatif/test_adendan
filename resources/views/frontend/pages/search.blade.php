@php
    use Carbon\Carbon;
    $today = Carbon::today();
@endphp
@extends('frontend.layouts.master')
@section('title')
    الإستعلامات
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">الإستعلامات</li>
@endsection
@section('kicker', 'الإستعلامات')
@section('heading', 'اعرف اشتراكك ومواعيد البلد')
@section('lead', 'استعلم عن اشتراكك ومستحقاتك بالرقم القومي، واعرف مقابر الجمعية ومواعيد الأفراح الجاية.')
@section('site')
    <section class="page-section inquiries">
        <div class="container">
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="notice notice--error" id="error"><p>{{ $error }}</p></div>
                @endforeach
            @endif

            @include('frontend.partials.pill-tabs', [
                'tabs' => [
                    ['id' => 'subscription-tab', 'label' => 'الإشتراكات', 'icon' => 'card'],
                    ['id' => 'tomb', 'label' => 'المقابر', 'icon' => 'dome'],
                    ['id' => 'wedding', 'label' => 'مواعيد الأفراح', 'icon' => 'rings'],
                ],
                'label' => 'أقسام الإستعلامات',
            ])
            <div class="tab-content">
                <div class="tab-pane fade show active" id="subscription-tab" role="tabpanel" aria-labelledby="subscription-tab-btn">
                    <div class="lookup">
                        <span class="lookup__icon"><svg class="icon" aria-hidden="true"><use href="#i-search"/></svg></span>
                        <h2>استعلم عن اشتراكك</h2>
                        <p>اكتب <strong>الرقم القومي</strong> (١٤ رقم) وهتلاقي حالة اشتراكك والمبالغ المستحقة عليك.</p>
                        <form id="searchBySsnForm" method="post" class="lookup__form">
                            @csrf
                            <label class="visually-hidden" for="ssn">الرقم القومي</label>
                            <input type="number" name="ssn" id="ssn" class="form-control" placeholder="الرقم القومي" inputmode="numeric" autocomplete="off">
                            <button type="submit" class="btn btn--teal">
                                <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                                بحث
                            </button>
                        </form>
                    </div>
                    <div id="searchResult" class="lookup-result" aria-live="polite"></div>
                </div>

                <div class="tab-pane fade" id="tomb" role="tabpanel" aria-labelledby="tomb-btn">
                    @if (count($tombsByRegion) > 0)
                        @foreach ($tombsByRegion as $region => $tombs)
                            <section class="group-block" aria-label="مقابر {{ $region }}">
                                <h2 class="group-block__title"><svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg>مقابر {{ $region }}</h2>
                                <ul class="tile-grid">
                                    @foreach ($tombs as $tomb)
                                        <li class="tile">
                                            <span class="tile__icon"><svg class="icon" aria-hidden="true"><use href="#i-dome"/></svg></span>
                                            <h3>{{ $tomb->title }}</h3>
                                            <dl class="tile__facts">
                                                <div><dt>إسم التربي</dt><dd>{{ $tomb->tomb_guard_name }}</dd></div>
                                                <div><dt>رقم المحمول</dt><dd>@if ($tomb->tomb_guard_number)<a href="tel:{{ $tomb->tomb_guard_number }}"><bdi dir="ltr" class="num">{{ $tomb->tomb_guard_number }}</bdi></a>@endif</dd></div>
                                            </dl>
                                            @if ($tomb->location)
                                                <a class="btn btn--ghost tile__action" href="{{ $tomb->location }}" target="_blank" rel="noopener">
                                                    <svg class="icon" aria-hidden="true"><use href="#i-pin"/></svg>
                                                    الموقع
                                                </a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endforeach
                    @else
                        @include('frontend.partials.empty', ['icon' => 'dome', 'message' => 'لا توجد مقابر مسجلة حاليا'])
                    @endif
                </div>

                <div class="tab-pane fade" id="wedding" role="tabpanel" aria-labelledby="wedding-btn">
                    @if (count($weddingsByMonth) > 0)
                        @foreach ($weddingsByMonth as $month => $weddings)
                            <section class="group-block" aria-label="أفراح شهر {{ $month }}">
                                <h2 class="group-block__title"><svg class="icon" aria-hidden="true"><use href="#i-calendar"/></svg>أفراح شهر {{ $month }}</h2>
                                <div class="table-card">
                                    <table class="data-table">
                                        <thead>
                                            <tr>
                                                <th>اليوم</th>
                                                <th>تاريخ المناسبة</th>
                                                <th>إسم العريس</th>
                                                <th>والد العروس</th>
                                                <th>المكان</th>
                                                <th>من الساعة</th>
                                                <th>الى الساعة</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($weddings->filter(function($wed) use ($today) { return Carbon::parse($wed->date)->startOfDay()->gte($today); })->sortBy('date') as $wed)
                                                <tr>
                                                    <td data-label="اليوم">{{ $wed->day }}</td>
                                                    <td data-label="تاريخ المناسبة"><bdi class="num">{{ $wed->date }}</bdi></td>
                                                    <td data-label="إسم العريس">{{ $wed->groom_name }}</td>
                                                    <td data-label="والد العروس">كريمة/{{ $wed->pride_father_name }}</td>
                                                    <td data-label="المكان">{{ $wed->address }}</td>
                                                    <td data-label="من الساعة" dir="ltr">{{ $wed->from_time ? $wed->from_time : 'لم يحدد بعد' }}</td>
                                                    <td data-label="الى الساعة" dir="ltr">{{ $wed->to_time ? $wed->to_time : 'لم يحدد بعد' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </section>
                        @endforeach
                    @else
                        @include('frontend.partials.empty', ['icon' => 'rings', 'message' => 'لا توجد مناسبات حاليا'])
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
