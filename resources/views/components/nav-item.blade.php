@props(['title', 'icon', 'routes' => []])

@php
    $isActive = in_array(request()->route()->getName(), $routes ?? []);
    $firstRoute = $routes[0] ?? '#';
@endphp

<li class="nav-item">
    <a href="{{ route($firstRoute) }}"
       class="nav-link {{ $isActive ? 'active' : '' }}">
        <i class="nav-icon {{ $icon }}"></i>
        <p>{{ $title }}</p>
    </a>
</li>
