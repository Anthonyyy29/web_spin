@php
    $links = [
        ['Home', 'home', 'home'],
        ['Listen', 'listen', 'listen'],
        ['News', 'news', 'news'],
        ['Crew', 'crew', 'crew'],
        ['About', 'aboutus', 'aboutus'],
    ];
@endphp
<nav class="spin-nav navbar navbar-expand-lg sticky-top" aria-label="Navigasi utama">
    <div class="container spin-nav__inner">
        <a class="navbar-brand spin-nav__brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo-strfm.jpg') }}" alt="Spin The Radio FM" width="56" height="56">
        </a>
        <button class="spin-nav__toggle navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav spin-nav__links mx-lg-auto">
                @foreach ($links as [$label, $name, $pattern])
                    <li class="nav-item">
                        <a class="spin-nav__link {{ (request()->routeIs($name) || request()->is($pattern.'*')) ? 'is-active' : '' }}" href="{{ route($name) }}" @if ((request()->routeIs($name) || request()->is($pattern.'*'))) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="position-relative spin-nav__search">
                <form class="spin-search" action="{{ url('/listen/search') }}" method="GET" role="search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input id="searchInput" type="search" name="query" placeholder="Cari program, crew, berita" autocomplete="off" aria-label="Cari podcast">
                </form>
                <div id="suggestionBox" class="list-group position-absolute w-100 shadow d-none"></div>
            </div>
        </div>
    </div>
</nav>
<script>
    const BASE_URL = "/";
</script>
