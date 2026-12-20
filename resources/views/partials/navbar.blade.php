<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Fasilitas Kota</a>

        <div class="navbar-nav me-auto">
            <a class="nav-link" href="{{ route('home') }}">Home</a>
            <a class="nav-link" href="{{ route('profil') }}">Profil</a>

            @auth
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('reports.index') }}">Laporan</a>

                {{-- Menu khusus Admin (pengamanan sebenarnya ada di middleware route) --}}
                @if (auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('admin.kategori.index') }}">Kelola Kategori</a>
                @endif
            @endauth
        </div>

        <div class="d-flex align-items-center">
            @auth
                <span class="me-2 text-white">
                    Halo, {{ auth()->user()->name }}
                    <span class="badge text-bg-light">{{ auth()->user()->role }}</span>
                </span>

                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="btn btn-light btn-sm me-1">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Register</a>
            @endguest
        </div>
    </div>
</nav>