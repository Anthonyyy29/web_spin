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
    <div class="spin-container spin-nav__inner">
        <a class="navbar-brand spin-nav__brand" href="{{ route('home') }}">
            <span class="logo-crop"><img src="{{ asset('assets/img/logo-strfm.jpg') }}" alt="Spin The Radio FM" width="78" height="52"></span>
        </a>
        <div class="spin-nav__actions d-lg-none">
            <button class="spin-nav__toggle" type="button" id="navSearchToggle" aria-controls="navbarNav" aria-expanded="false" aria-label="Cari podcast">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            </button>
            <button class="spin-nav__toggle navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Buka menu">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="position-relative spin-nav__search">
                <form class="spin-search" action="{{ url('/listen/search') }}" method="GET" role="search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input id="searchInput" type="search" name="query" placeholder="Cari podcast" autocomplete="off" aria-label="Cari podcast">
                </form>
                <div id="suggestionBox" class="list-group position-absolute w-100 shadow d-none"></div>
            </div>
            <ul class="navbar-nav spin-nav__links mx-lg-auto">
                @foreach ($links as [$label, $name, $pattern])
                    @php($isActive = request()->routeIs($name) || request()->is($pattern.'*'))
                    <li class="nav-item">
                        <a class="spin-nav__link {{ $isActive ? 'is-active' : '' }}" href="{{ route($name) }}" @if ($isActive) aria-current="page" @endif>{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="spin-nav__scrim" aria-hidden="true"></div>
    </div>
</nav>
<script>
    const BASE_URL = "/";

    (function () {
        const nav = document.querySelector('.spin-nav');
        const search = nav.querySelector('.spin-nav__search');
        const links = nav.querySelector('.spin-nav__links');
        const desktop = window.matchMedia('(min-width: 992px)');
        const syncDomOrder = function () {
            if (desktop.matches) {
                links.after(search);
            } else {
                links.before(search);
            }
        };
        syncDomOrder();
        desktop.addEventListener('change', syncDomOrder);
    })();
</script>
