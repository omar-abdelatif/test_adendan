{{--
    Pill tab buttons (Bootstrap tabs). Expects $tabs: list of
    ['id' => pane id, 'label' => text, 'icon' => sprite id, 'count' => optional number],
    and optional $active (pane id) and $label (aria label).
--}}
@php($active = $active ?? $tabs[0]['id'])
<ul class="pill-tabs" role="tablist" aria-label="{{ $label ?? 'الأقسام' }}">
    @foreach ($tabs as $tab)
        <li role="presentation">
            <button class="{{ $tab['id'] === $active ? 'active' : '' }}" id="{{ $tab['id'] }}-btn" type="button" data-bs-toggle="pill" data-bs-target="#{{ $tab['id'] }}" role="tab" aria-controls="{{ $tab['id'] }}" aria-selected="{{ $tab['id'] === $active ? 'true' : 'false' }}">
                @isset($tab['icon'])<svg class="icon" aria-hidden="true"><use href="#i-{{ $tab['icon'] }}"/></svg>@endisset
                {{ $tab['label'] }}
                @isset($tab['count'])<span class="pill-tabs__count num">{{ $tab['count'] }}</span>@endisset
            </button>
        </li>
    @endforeach
</ul>
