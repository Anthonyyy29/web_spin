<x-public.layout active="crew" title="Our Crew — Spin The Radio FM">
    <x-public.page-header
        title="OUR CREW"
        :breadcrumbs="[['label' => 'Home', 'url' => '/home'], ['label' => 'Crew']]" />

    <section class="spin-band spin-band--cream">
        <div class="spin-container">
            @if ($crew->isNotEmpty())
                <div class="spin-grid-crew">
                    @foreach ($crew as $anggota)
                        <x-public.crew-card :crew="$anggota" :index="$loop->index" />
                    @endforeach
                </div>
            @else
                <div class="spin-empty-card">Belum ada crew.</div>
            @endif
        </div>
        <div class="card_Container">
            <!-- Team Member Cards -->
            @foreach ($crew as $anggota)
            <div class="card">
                <div class="imbBx">
                    <img src="/assets/uploads/{{ $anggota['image'] }}" alt="" >
                </div>
                <div class="content">
                    <div class="contentBx">
                        <h3>{{ $anggota['name'] }}</h3>
                    </div>
                    <ul class="sci">
                        <li>
                            <a href="{{ $anggota['instagram_link'] }}">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{ $anggota['linkedin_link'] }}">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-10">
        <div class="container">
            <div class="row">
                <!-- Logo & Deskripsi -->
                <div class="col-md-3 mt-3">
                    <img src="/assets/img/logo-strfm.jpg" alt="STRFM Logo" width="80" class="mb-2" />
                    <p class="small">
                        🎧 <strong>STRFM - Suara Mahasiswa, Suara Perubahan</strong><br />
                        Dengarkan, berpartisipasi, dan jadilah bagian dari gelombang inspirasi.
                    </p>
                </div>

                <!-- Produk -->
                <div class="col-md-3 mt-3">
                    <h5>Product</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none d-block link-opacity-75-hover mb-2">Listen</a></li>
                        <li><a href="#" class="text-white text-decoration-none d-block link-opacity-75-hover mb-2">News</a></li>
                        <li><a href="#" class="text-white text-decoration-none d-block link-opacity-75-hover mb-2">About Us</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-md-3 text-center mt-3">
                    <h5>Social Media</h5>
                    <ul class="list-unstyled">
                        <li class="d-flex justify-content-center align-items-center gap-2 mb-2">
                            <img src="assets/img/spotify.png" alt="Spotify" width="30" height="30">
                            <a href="#" class="text-white text-decoration-none link-opacity-75-hover">Spin The Radio FM</a>
                        </li>
                        <li class="d-flex justify-content-center align-items-center gap-2 mb-2">
                            <img src="assets/img/ig.png" alt="Instagram" width="30" height="30">
                            <a href="#" class="text-white text-decoration-none link-opacity-75-hover">@spintheradiofm</a>
                        </li>
                        <li class="d-flex justify-content-center align-items-center gap-2 mb-2">
                            <img src="assets/img/tiktok.png" alt="TikTok" width="30" height="30">
                            <a href="#" class="text-white text-decoration-none link-opacity-75-hover">@spintheradiofm</a>
                        </li>
                        <li class="d-flex justify-content-center align-items-center gap-2">
                            <img src="assets/img/yt.png" alt="YouTube" width="30" height="30">
                            <a href="#" class="text-white text-decoration-none link-opacity-75-hover">@spintheradiofm</a>
                        </li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div class="col-md-3 mt-3">
                    <h5>Contact</h5>
                    <p class="mb-1"><i class="fa-solid fa-phone me-2"></i> <strong>08128239233</strong></p>
                    <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i> <strong>strfm@gmail.com</strong></p>
                    <p><i class="fa-solid fa-location-dot me-2"></i> Universitas Esa Unggul Kampus Bekasi</p>
                </div>
            </div>
        </div>

        <!-- Copyright Section -->
        <div class="footerCopy bg-primary text-white py-2 mt-2">
            <p class="mb-0 fs-6">Copyright © 2025 Spin The Radio FM Universitas Esa Unggul Kampus Bekasi. All Rights Reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="/assets/js/searchpodcast.js"></script>
</body>

</html>
