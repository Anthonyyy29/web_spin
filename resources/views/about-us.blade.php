<x-layouts.public title="About Us - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="@versionedAsset('assets/css/owl.carousel.min.css')">
        <link rel="stylesheet" href="@versionedAsset('assets/css/pages/about.css')">
    @endpush

    <x-public.page-header title="About Us" :crumbs="[['Home', route('home')], ['About Us', null]]" />

    <section class="band band--sky about-band" aria-labelledby="about-kabinet">
        <div class="about-wrap">
            <article class="about-card">
                <div class="about-card__cover">
                    <img src="/assets/img/cover.png" alt="Cover Kabinet Sonavara" loading="lazy">
                </div>
                <div class="about-card__body">
                    <x-public.sticker tag="h2" size="sm" id="about-kabinet">Kabinet Sonavara</x-public.sticker>
                    <p class="about-card__text">"Sona" berasal dari kata sonus bahasa Latin yang berarti suara atau bunyi. Kata ini merepresentasikan identitas utama Spin The Radio FM sebagai media yang lahir dari suara, komunikasi, dan penyampaian cerita.</p>
                    <p class="about-card__text">"Vara" dapat dikaitkan dengan bahasa Sanskerta, yang memiliki makna unggul, terbaik, atau pilihan. Makna ini menggambarkan harapan untuk menghadirkan kualitas terbaik dalam setiap proses, karya, dan kontribusi yang diberikan oleh anggota Spin The Radio FM.</p>
                    <p class="about-card__text">Perpaduan Sonus + Vara dapat dimaknai sebagai “suara yang unggul” atau “suara yang membawa nilai terbaik.” Nama ini menggambarkan semangat untuk menjadikan setiap suara yang ada di dalam Spin The Radio FM bukan sekadar terdengar, tetapi mampu berkembang menjadi gagasan, karya, dan kontribusi yang bermakna.</p>

                    <h3 class="pill pill--pink about-tag about-tag--visi">Visi</h3>
                    <p class="about-card__text">Menjadikan Spin The Radio FM sebagai media kampus yang inovatif, profesional, inspiratif, dalam perkembangan media digital, serta menjadi wadah kolaborasi yang mampu mengembangkan potensi, kreativitas, dan prestasi mahasiswa melalui karya yang berdampak positif bagi lingkungan kampus.</p>

                    <h3 class="pill pill--sky about-tag about-tag--misi">Misi</h3>
                    <ol class="about-card__list">
                        <li>Menghadirkan program siaran dan konten digital yang kreatif, informatif, edukatif, serta relevan dengan kebutuhan dan minat mahasiswa.</li>
                        <li>Membangun budaya organisasi yang komunikatif, kolaboratif, inklusif, dan menjunjung tinggi rasa kekeluargaan, sehingga tercipta lingkungan yang nyaman untuk belajar, berkarya, dan berkembang bersama.</li>
                        <li>Mengembangkan kompetensi anggota melalui pelatihan, dan praktik langsung di bidang penyiaran, produksi konten, desain kreatif, videografi, serta pengelolaan media digital.</li>
                        <li>Memperluas kolaborasi dengan organisasi mahasiswa, komunitas, institusi pendidikan, media, untuk meningkatkan eksistensi dan dampak positif Spin The Radio FM.</li>
                        <li>Menjunjung tinggi etika, integritas, disiplin, dan profesionalisme dalam setiap proses kerja, penyelenggaraan program, serta aktivitas penyiaran sebagai wujud komitmen terhadap kualitas dan tanggung jawab organisasi.</li>
                    </ol>
                </div>
            </article>
        </div>
    </section>

    <section class="band band--pink about-band about-contact" aria-labelledby="about-contact-title">
        <div class="about-wrap">
            <x-public.sticker tag="h2" size="sm" id="about-contact-title">Find Us &amp; Reach Out</x-public.sticker>
            <div class="about-contact__row">
                <div class="about-map">
                    <iframe title="Peta lokasi Universitas Esa Unggul Kampus Bekasi"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.790071888161!2d106.9677595697861!3d-6.158864246696813!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698b4f86ba93ef%3A0xcf58e590de21713a!2sUniversitas%20Esa%20Unggul%20Kampus%20Bekasi!5e0!3m2!1sen!2sid!4v1743053543870!5m2!1sen!2sid"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="about-form">
                    <h3 class="about-form__title">Contact Us</h3>
                    <form action="/aboutus/sendmail" method="post" novalidate>
                        @csrf
                        @foreach ([
                            ['name', 'Full Name', 'text', 'Masukkan nama lengkap'],
                            ['email', 'Email', 'email', 'nama@email.com'],
                            ['subject', 'Subject', 'text', 'Subjek pesan'],
                        ] as [$field, $label, $type, $placeholder])
                            <div class="about-form__group">
                                <label for="{{ $field }}">{{ $label }}</label>
                                <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}" placeholder="{{ $placeholder }}"
                                    @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                                @error($field)
                                    <p class="about-form__error" id="{{ $field }}-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                        <div class="about-form__group">
                            <label for="message">Message</label>
                            <textarea name="message" id="message" rows="5" placeholder="Tulis pesan Anda di sini"
                                @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="about-form__error" id="message-error" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <x-public.pill type="submit">Send</x-public.pill>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @if ($sponsors->isNotEmpty())
        <section class="band band--lav about-band about-partners" aria-labelledby="about-partners-title">
            <div class="about-wrap">
                <x-public.sticker tag="h2" size="sm" id="about-partners-title">Our Satisfied Partners</x-public.sticker>
                <div class="owl-carousel logo_active">
                    @foreach ($sponsors as $sponsor)
                        <div class="about-partners__item">
                            <img class="about-partners__logo" src="/assets/uploads/{{ $sponsor['image'] }}" alt="" loading="lazy">
                        </div>
                    @endforeach
                </div>
                <p class="about-partners__hint"><span class="about-partners__dots" aria-hidden="true"></span>Logo bergulir otomatis ke kiri</p>
            </div>
        </section>
    @endif

    @push('scripts')
        <script src="@versionedAsset('assets/js/owl.carousel.min.js')"></script>
        <script src="@versionedAsset('assets/js/sponsors.js')"></script>
        @if ($errors->any())
            <script>
                document.querySelector('.about-form [aria-invalid="true"]')?.focus();
            </script>
        @endif
    @endpush
</x-layouts.public>
