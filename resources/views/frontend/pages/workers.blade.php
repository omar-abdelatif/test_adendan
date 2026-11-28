@extends('frontend.layouts.master')
@section('title')
    الحرفيين
@endsection
@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('site.index') }}">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">حرف و خدمات</li>
@endsection
@section('kicker', 'حرف وخدمات')
@section('heading', 'حرفيين من أهل البلد')
@section('lead', 'نجارة ونقاشة وكهربا وسباكة وفنيين، من أهل أدندان. اختار الحرفة وكلّم الحرفي على طول.')
@section('site')
    @php
        // 'prefix' keeps how each craft's numbers were shown before this redesign.
        $crafts = [
            ['id' => 'carpenter-tab', 'key' => 'carpenter', 'label' => 'نجارة', 'icon' => 'tool', 'prefix' => '20'],
            ['id' => 'painter-tab', 'key' => 'painter', 'label' => 'نقاشة', 'icon' => 'brush', 'prefix' => '20'],
            ['id' => 'electric-tab', 'key' => 'electric', 'label' => 'كهرباء', 'icon' => 'bolt', 'prefix' => '20'],
            ['id' => 'plumber-tab', 'key' => 'plumber', 'label' => 'سباكة', 'icon' => 'drop', 'prefix' => ''],
            ['id' => 'tech-tab', 'key' => 'tech', 'label' => 'فنيين', 'icon' => 'gear', 'prefix' => '20', 'showCraft' => true],
            ['id' => 'other-tab', 'key' => 'other', 'label' => 'أخرى', 'icon' => 'more', 'prefix' => '20', 'showCraft' => true],
        ];
        foreach ($crafts as &$craft) {
            $craft['items'] = ${$craft['key']};
            $craft['count'] = ${$craft['key'].'Count'};
        }
        unset($craft);
        $active = collect($crafts)->first(fn ($c) => request()->has($c['key'].'_page'))['id'] ?? 'carpenter-tab';
    @endphp
    <section class="page-section">
        <div class="container">
            @include('frontend.partials.pill-tabs', ['tabs' => $crafts, 'active' => $active, 'label' => 'الحرف'])
            <div class="tab-content">
                @foreach ($crafts as $craft)
                    <div class="tab-pane fade {{ $craft['id'] === $active ? 'show active' : '' }}" id="{{ $craft['id'] }}" role="tabpanel" aria-labelledby="{{ $craft['id'] }}-btn">
                        @if ($craft['count'] >= 1)
                            <ul class="tile-grid">
                                @foreach ($craft['items'] as $worker)
                                    @php($phone = $craft['prefix'].$worker->phone_number)
                                    @php($tel = str_starts_with($phone, '20') ? '+'.$phone : $phone)
                                    <li class="tile">
                                        <span class="tile__icon"><svg class="icon" aria-hidden="true"><use href="#i-{{ $craft['icon'] }}"/></svg></span>
                                        <h3>{{ $worker->name }}</h3>
                                        <dl class="tile__facts">
                                            @if ($craft['showCraft'] ?? false)
                                                <div><dt>المهنة</dt><dd>{{ $worker->other_craft }}</dd></div>
                                            @endif
                                            <div><dt>السكن</dt><dd>{{ $worker->location }}</dd></div>
                                            <div><dt>رقم التلفون</dt><dd><bdi dir="ltr" class="num">{{ $phone }}</bdi></dd></div>
                                        </dl>
                                        <a class="btn btn--teal tile__action" href="tel:{{ $tel }}">
                                            <svg class="icon" aria-hidden="true"><use href="#i-phone"/></svg>
                                            اتصل
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="pager">
                                {{ $craft['items']->fragment($craft['id'])->links('vendor.pagination.bootstrap-5') }}
                            </div>
                        @else
                            @include('frontend.partials.empty', ['icon' => $craft['icon'], 'message' => $craft['key'] === 'tech' ? 'لا يوجد فني في هذا القسم حاليا' : 'لا يوجد حرفي في هذا القسم حاليا'])
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
