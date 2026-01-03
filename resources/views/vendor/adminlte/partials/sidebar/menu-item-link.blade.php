{{--  <li @isset($item['id']) id="{{ $item['id'] }}" @endisset class="nav-item">

    <a class="nav-link {{ $item['class'] }} @isset($item['shift']) {{ $item['shift'] }} @endisset"
       href="{{ $item['href'] }}" @isset($item['target']) target="{{ $item['target'] }}" @endisset
       {!! $item['data-compiled'] ?? '' !!}>

        <i class="nav-icon {{ $item['icon'] ?? 'far fa-fw fa-circle' }} {{
            isset($item['icon_color']) ? 'text-'.$item['icon_color'] : ''
        }}"></i>

        <p>
            {{ $item['text'] }}

            @isset($item['label'])
                <span class="badge badge-{{ $item['label_color'] ?? 'primary' }} right">
                    {{ $item['label'] }}
                </span>
            @endisset
        </p>

    </a>

</li>  --}}

@php
    $isAdmin = auth()->check() && auth()->user()->hasRole('admin');
@endphp

@if($item['text'] === 'Profile' && ! $isAdmin)
    {{-- hide profile --}}
@else
<li @isset($item['id']) id="{{ $item['id'] }}" @endisset class="nav-item">
    <a class="nav-link {{ $item['class'] }}"
       href="{{ $item['href'] }}">

        <i class="nav-icon {{ $item['icon'] ?? 'far fa-fw fa-circle' }}"></i>
        <p>{{ $item['text'] }}</p>
    </a>
</li>
@endif

