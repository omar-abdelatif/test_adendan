@php
    $tabs = [
        'location' => ['السكن', 'map-pin'],
        'age' => ['السن', 'calendar'],
        'jobs' => ['الوظائف', 'briefcase'],
        'associates' => ['المنتسبين', 'user-check'],
    ];
@endphp
@extends('layouts.master')
@section('title', 'السكن والسن والوظائف والمنتسبين')
@section('content')
    <x-nb.page title="السكن والسن والوظائف والمنتسبين" subtitle="الأعضاء ساكنين فين، أعمارهم، بيشتغلوا إيه، ومين منهم منتسب" :crumbs="['التقارير']">
        <x-slot:actions>
            <x-nb.button variant="ghost" icon="printer" onclick="window.print()">طباعة</x-nb.button>
        </x-slot:actions>
    </x-nb.page>

    <x-nb.card flush>
        <div class="nb-tabs" data-nb-tabs role="tablist">
            @foreach ($tabs as $key => [$label, $icon])
                <button type="button" @class(['is-on' => $tab === $key]) data-nb-tab="#tab-{{ $key }}" role="tab" aria-selected="{{ $tab === $key ? 'true' : 'false' }}"><i data-feather="{{ $icon }}"></i>{{ $label }}</button>
            @endforeach
        </div>

        @foreach (array_keys($tabs) as $key)
            <div id="tab-{{ $key }}" role="tabpanel" style="padding: 14px" @if ($tab !== $key) hidden @endif>
                @include('pages.reports.members.'.$key)
            </div>
        @endforeach
    </x-nb.card>
@endsection
