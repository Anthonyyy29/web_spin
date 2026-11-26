<footer class="spin-footer">
    <div class="spin-container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-12">
                <span class="logo-crop spin-footer__logo"><img src="{{ asset('assets/img/logo-strfm.jpg') }}" alt="STRFM Logo" width="140" height="95"></span>
                <p class="small mt-3 mb-0">
                    STRFM - The Best Radio Campus<br>
                    Good Looking Tidak Perlu, Suara Nomor Satu!
                </p>
            </div>
            <div class="col-lg-2 col-sm-4 col-12">
                <h2 class="spin-footer__title">Product</h2>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('listen') }}">Listen</a></li>
                    <li><a href="{{ route('news') }}">News</a></li>
                    <li><a href="{{ route('aboutus') }}">About Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-sm-8 col-12">
                <h2 class="spin-footer__title">Social Media</h2>
                <ul class="list-unstyled mb-0 spin-footer__social">
                    <li><img src="{{ asset('assets/img/spotify.png') }}" alt="" width="22" height="22"><a href="#">Spotify · Spin The Radio FM</a></li>
                    <li><img src="{{ asset('assets/img/ig.png') }}" alt="" width="22" height="22"><a href="#">Instagram · @spintheradiofm</a></li>
                    <li><img src="{{ asset('assets/img/tiktok.png') }}" alt="" width="22" height="22"><a href="#">TikTok · @spintheradiofm</a></li>
                    <li><img src="{{ asset('assets/img/yt.png') }}" alt="" width="22" height="22"><a href="#">YouTube · @spintheradiofm</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-12">
                <h2 class="spin-footer__title">Contact</h2>
                <p class="mb-2"><i class="fa-solid fa-phone me-2" aria-hidden="true"></i>+62 812-1975-2441</p>
                <p class="mb-2"><i class="fa-solid fa-envelope me-2" aria-hidden="true"></i>publicrelations.strfm@gmail.com</p>
                <p class="mb-0"><i class="fa-solid fa-location-dot me-2" aria-hidden="true"></i>Universitas Esa Unggul Kampus Bekasi</p>
            </div>
        </div>
        <div class="spin-footer__copy">
            <p class="mb-0">Copyright © {{ date('Y') }} Spin The Radio FM Universitas Esa Unggul Kampus Bekasi. All Rights Reserved.</p>
        </div>
    </div>
</footer>
