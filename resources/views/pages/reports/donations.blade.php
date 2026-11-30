@php
    $tabs = [
        'inner' => ['الداخلية (الأعضاء)', 'users', $donations->count()],
        'outer' => ['الخارجية (المتبرعين)', 'gift', $donators->count()],
    ];
@endphp
@extends('layouts.master')
@section('title', 'التبرعات')
@section('content')
    <x-nb.page title="التبرعات" subtitle="تبرعات الأعضاء، وتبرعات المتبرعين من بره العضوية" :crumbs="['التقارير']">
        <x-slot:actions>
            <x-nb.button variant="ghost" icon="gift" :href="route('donators.all')">المتبرعين</x-nb.button>
            <x-nb.button variant="ghost" icon="printer" onclick="window.print()">طباعة</x-nb.button>
        </x-slot:actions>
    </x-nb.page>

    <x-nb.card flush>
        <div class="nb-tabs" data-nb-tabs role="tablist">
            @foreach ($tabs as $key => [$label, $icon, $count])
                <button type="button" @class(['is-on' => $tab === $key]) data-nb-tab="#tab-{{ $key }}" role="tab" aria-selected="{{ $tab === $key ? 'true' : 'false' }}"><i data-feather="{{ $icon }}"></i>{{ $label }} <em>{{ $count }}</em></button>
            @endforeach
        </div>

        @foreach (array_keys($tabs) as $key)
            <div id="tab-{{ $key }}" role="tabpanel" style="padding: 14px" @if ($tab !== $key) hidden @endif>
                @include('pages.reports.donations.'.$key)
            </div>
        @endforeach
    </x-nb.card>
@endsection
