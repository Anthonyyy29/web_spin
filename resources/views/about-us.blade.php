<x-public.layout active="about" title="About Us — Spin The Radio FM">
    <x-public.page-header
        title="ABOUT US"
        :breadcrumbs="[['label' => 'Home', 'url' => '/home'], ['label' => 'About Us']]" />

    {{-- Section 1: Kabinet Sonavara (Full-bleed Sky) --}}
    <section class="spin-band spin-band--sky">
        <div class="spin-container">
            <div class="spin-about-card">
                <div class="spin-about-card__media">
                    <img src="/assets/img/cover.png" alt="Kabinet Sonavara — Spin The Radio FM" />
                </div>

                <div class="spin-about-card__body">
                    <x-public.sticker text="KABINET SONAVARA" tone="yellow" size="m" tag="h2" />

                    <p class="spin-about-card__text">
                        &ldquo;Sona&rdquo; berasal dari kata <em>sonus</em> bahasa Latin yang berarti suara atau bunyi. Kata ini merepresentasikan identitas utama Spin The Radio FM sebagai media yang lahir dari suara, komunikasi, dan penyampaian cerita.
                    </p>
                    <p class="spin-about-card__text">
                        &ldquo;Vara&rdquo; dapat dikaitkan dengan bahasa Sanskerta, yang memiliki makna unggul, terbaik, atau pilihan. Makna ini menggambarkan harapan untuk menghadirkan kualitas terbaik dalam setiap proses, karya, dan kontribusi yang diberikan oleh anggota Spin The Radio FM.
                    </p>
                    <p class="spin-about-card__text">
                        Perpaduan <strong>Sonus + Vara</strong> dapat dimaknai sebagai &ldquo;suara yang unggul&rdquo; atau &ldquo;suara yang membawa nilai terbaik.&rdquo; Nama ini menggambarkan semangat untuk menjadikan setiap suara di dalam Spin The Radio FM bukan sekadar terdengar, tetapi mampu berkembang menjadi gagasan, karya, dan kontribusi yang bermakna.
                    </p>

                    {{-- Visi --}}
                    <span class="spin-pill spin-pill--pink spin-pill--m">VISI</span>
                    <p class="spin-about-card__text">
                        Menjadikan Spin The Radio FM sebagai media kampus yang inovatif, profesional, inspiratif, dalam perkembangan media digital, serta menjadi wadah kolaborasi yang mampu mengembangkan potensi, kreativitas, dan prestasi mahasiswa melalui karya yang berdampak positif bagi lingkungan kampus.
                    </p>

                    {{-- Misi --}}
                    <span class="spin-pill spin-pill--sky spin-pill--m">MISI</span>
                    <ol class="spin-misi-list">
                        <li class="spin-misi-item">
                            <span class="spin-misi-num">1</span>
                            <p>Menghadirkan program siaran dan konten digital yang kreatif, informatif, edukatif, serta relevan dengan kebutuhan dan minat mahasiswa.</p>
                        </li>
                        <li class="spin-misi-item">
                            <span class="spin-misi-num">2</span>
                            <p>Membangun budaya organisasi yang komunikatif, kolaboratif, inklusif, dan menjunjung tinggi rasa kekeluargaan, sehingga tercipta lingkungan yang nyaman untuk belajar, berkarya, dan berkembang bersama.</p>
                        </li>
                        <li class="spin-misi-item">
                            <span class="spin-misi-num">3</span>
                            <p>Mengembangkan kompetensi anggota melalui pelatihan, dan praktik langsung di bidang penyiaran, produksi konten, desain kreatif, videografi, serta pengelolaan media digital.</p>
                        </li>
                        <li class="spin-misi-item">
                            <span class="spin-misi-num">4</span>
                            <p>Memperluas kolaborasi dengan organisasi mahasiswa, komunitas, institusi pendidikan, media, untuk meningkatkan eksistensi dan dampak positif Spin The Radio FM.</p>
                        </li>
                        <li class="spin-misi-item">
                            <span class="spin-misi-num">5</span>
                            <p>Menjunjung tinggi etika, integritas, disiplin, dan profesionalisme dalam setiap proses kerja, penyelenggaraan program, serta aktivitas penyiaran sebagai wujud komitmen terhadap kualitas dan tanggung jawab organisasi.</p>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Find Us & Reach Out (Full-bleed Pink) --}}
    <section class="spin-band spin-band--pink">
        <div class="spin-container">
            <div class="spin-section__header">
                <x-public.sticker text="FIND US & REACH OUT" tone="yellow" size="m" tag="h2" />
            </div>

            <div class="spin-contact-grid">
                {{-- Google Maps --}}
                <div class="spin-map-card">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.790071888161!2d106.9677595697861!3d-6.158864246696813!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698b4f86ba93ef%3A0xcf58e590de21713a!2sUniversitas%20Esa%20Unggul%20Kampus%20Bekasi!5e0!3m2!1sen!2sid!4v1743053543870!5m2!1sen!2sid"
                        title="Lokasi Universitas Esa Unggul Kampus Bekasi"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                {{-- Form Kontak --}}
                <div class="spin-form-card">
                    <h3 class="spin-form-card__title">Contact Us</h3>

                    <form action="/aboutus/sendmail" method="POST" class="spin-form-stack">
                        @csrf

                        <div class="spin-field">
                            <label for="name" class="spin-field__label">Full Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                                @error('name') aria-invalid="true" @enderror
                                class="spin-field__control {{ $errors->has('name') ? 'is-invalid' : '' }}" />
                            @error('name')
                                <p class="spin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="spin-field">
                            <label for="email" class="spin-field__label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                                @error('email') aria-invalid="true" @enderror
                                class="spin-field__control {{ $errors->has('email') ? 'is-invalid' : '' }}" />
                            @error('email')
                                <p class="spin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="spin-field">
                            <label for="subject" class="spin-field__label">Subject</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Subjek pesan"
                                @error('subject') aria-invalid="true" @enderror
                                class="spin-field__control {{ $errors->has('subject') ? 'is-invalid' : '' }}" />
                            @error('subject')
                                <p class="spin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="spin-field">
                            <label for="message" class="spin-field__label">Message</label>
                            <textarea id="message" name="message" rows="4" placeholder="Tulis pesan Anda di sini"
                                @error('message') aria-invalid="true" @enderror
                                class="spin-field__control {{ $errors->has('message') ? 'is-invalid' : '' }}">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="spin-field__error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <x-public.pill type="submit" tone="maroon" size="l" class="spin-pill--full-mobile">
                                Send
                            </x-public.pill>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Our Satisfied Partners (Full-bleed Lavender + Auto-scrolling Marquee) --}}
    <section class="spin-band spin-band--lavender">
        <div class="spin-container">
            <div class="spin-section__header">
                <x-public.sticker text="OUR SATISFIED PARTNERS" tone="yellow" size="m" tag="h2" />
            </div>

            @if ($sponsors->isNotEmpty())
                <div class="spin-sponsors-marquee">
                    <div class="spin-sponsors-track">
                        @foreach ($sponsors as $sponsor)
                            <div class="spin-sponsor-card">
                                <img src="/assets/uploads/{{ $sponsor['image'] }}" alt="Partner logo" loading="lazy" />
                            </div>
                        @endforeach
                        @foreach ($sponsors as $sponsor)
                            <div class="spin-sponsor-card" aria-hidden="true">
                                <img src="/assets/uploads/{{ $sponsor['image'] }}" alt="" loading="lazy" />
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="spin-sponsors-hint">
                    <span class="spin-sponsors-hint__dots" aria-hidden="true">
                        <span></span><span></span><span></span>
                    </span>
                    <span>Logo bergulir otomatis ke kiri</span>
                </div>
            @else
                <div class="spin-empty-card">Belum ada data partner.</div>
            @endif
        </div>
    </section>
</x-public.layout>
