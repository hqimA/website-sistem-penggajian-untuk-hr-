<div class="sidebar">
    <a class="navbar-brand mb-3 fs-5 fw-bold" href="#">Sistem Penggajian</a>
    <hr>
    <ul class="nav nav-pills flex-column mb-3">
        <li class="nav-item mb-1">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        @if(isset($user) && $user->role === 'hr')
            <li class="nav-item mb-1">
                <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check me-2"></i> Absensi
                </a>
            </li>
        @endif
    </ul>

    <div class="mt-auto">
        @if(isset($user))
            <div class="small mb-2">{{ $user->name }} ({{ $user->role }})</div>
        @endif
        <form method="POST" action="/logout">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100">Logout</button>
        </form>
    </div>
</div>
