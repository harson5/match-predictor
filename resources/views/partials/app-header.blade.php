<header>
    <div>
        <h1>Match Predictor</h1>
        <p class="muted">
            Hello, {{ auth()->user()->name }}
            @if (auth()->user()->isAdmin())
                <span class="admin-badge">Admin</span>
            @endif
        </p>
    </div>
    <div style="display:flex;align-items:center;gap:1rem;">
        <span class="score-badge">Total score: {{ $totalScore }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-secondary">Logout</button>
        </form>
    </div>
</header>

<nav class="tabs">
    <a href="{{ route('matches.index') }}" class="tab {{ request()->routeIs('matches.index') ? 'active' : '' }}">Today's Matches</a>
    <a href="{{ route('user-results.index') }}" class="tab {{ request()->routeIs('user-results.index') ? 'active' : '' }}">My Results</a>
    <a href="{{ route('all-users-results.index') }}" class="tab {{ request()->routeIs('all-users-results.index') ? 'active' : '' }}">All Users Results</a>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.matches.index') }}" class="tab {{ request()->routeIs('admin.matches.*') ? 'active' : '' }}">Manage Matches</a>
    @endif
</nav>
