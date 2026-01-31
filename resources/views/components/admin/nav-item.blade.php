<li class="nav-item">
    <a class="nav-link {{ $route == request()->route()->getName() ? 'active' : '' }}" href="{{ route($route) }}">
        {{ $slot }}
    </a>
</li>