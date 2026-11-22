<x-layouts.public title="About Us - STRFM Esa Unggul">
    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/pages/about.css') }}">
    @endpush

    <x-public.page-header title="About Us" :crumbs="[['Home', route('home')], ['About Us', null]]" />

    <section class="about-intro" aria-labelledby="about-kabinet">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-4 text-center">
                    <img class="about-intro__cover" src="/assets/img/cover.png" alt="Cover Kabinet Sonavara" loading="lazy">
                </div>
                <div class="col-lg-8">
                    <x-public.sticker tag="h2" size="sm" id="about-kabinet">Kabinet Sonavara</x-public.sticker>
                    <p class="about-intro__text">"Sona" berasal dari kata sonus bahasa Latin yang berarti suara atau bunyi. Kata ini merepresentasikan identitas utama Spin The Radio FM sebagai media yang lahir dari suara, komunikasi, dan penyampaian cerita.</p>
                    <p class="about-intro__text">"Vara" dapat dikaitkan dengan bahasa Sanskerta, yang memiliki makna unggul, terbaik, atau pilihan. Makna ini menggambarkan harapan untuk menghadirkan kualitas terbaik dalam setiap proses, karya, dan kontribusi yang diberikan oleh anggota Spin The Radio FM.</p>
                    <p class="about-intro__text">Perpaduan Sonus + Vara dapat dimaknai sebagai “suara yang unggul” atau “suara yang membawa nilai terbaik.” Nama ini menggambarkan semangat untuk menjadikan setiap suara yang ada di dalam Spin The Radio FM bukan sekadar terdengar, tetapi mampu berkembang menjadi gagasan, karya, dan kontribusi yang bermakna.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="about-visimisi" aria-label="Visi dan misi">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <article class="about-card about-card--visi">
                        <h3 class="about-card__title">Visi</h3>
                        <p class="about-card__text">Menjadikan Spin The Radio FM sebagai media kampus yang inovatif, profesional, inspiratif, dalam perkembangan media digital, serta menjadi wadah kolaborasi yang mampu mengembangkan potensi, kreativitas, dan prestasi mahasiswa melalui karya yang berdampak positif bagi lingkungan kampus.</p>
                    </article>
                </div>
                <div class="col-lg-7">
                    <article class="about-card about-card--misi">
                        <h3 class="about-card__title">Misi</h3>
                        <ol class="about-card__list">
                            <li>1. Menghadirkan program siaran dan konten digital yang kreatif, informatif, edukatif, serta relevan dengan kebutuhan dan minat mahasiswa.</li>
                            <li>2. Membangun budaya organisasi yang komunikatif, kolaboratif, inklusif, dan menjunjung tinggi rasa kekeluargaan, sehingga tercipta lingkungan yang nyaman untuk belajar, berkarya, dan berkembang bersama.</li>
                            <li>3. Mengembangkan kompetensi anggota melalui pelatihan, dan praktik langsung di bidang penyiaran, produksi konten, desain kreatif, videografi, serta pengelolaan media digital.</li>
                            <li>4. Memperluas kolaborasi dengan organisasi mahasiswa, komunitas, institusi pendidikan, media, untuk meningkatkan eksistensi dan dampak positif Spin The Radio FM.</li>
                            <li>5. Menjunjung tinggi etika, integritas, disiplin, dan profesionalisme dalam setiap proses kerja, penyelenggaraan program, serta aktivitas penyiaran sebagai wujud komitmen terhadap kualitas dan tanggung jawab organisasi.</li>
                        </ol>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="about-contact" aria-labelledby="about-contact-title">
        <div class="container">
            <x-public.sticker tag="h2" size="sm" id="about-contact-title">Find Us &amp; Reach Out</x-public.sticker>
            <div class="row g-4 mt-1">
                <div class="col-lg-6">
                    <div class="about-map">
                        <iframe title="Peta lokasi Universitas Esa Unggul Kampus Bekasi"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.790071888161!2d106.9677595697861!3d-6.158864246696813!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e698b4f86ba93ef%3A0xcf58e590de21713a!2sUniversitas%20Esa%20Unggul%20Kampus%20Bekasi!5e0!3m2!1sen!2sid!4v1743053543870!5m2!1sen!2sid"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-form">
                        <h3 class="about-form__title">Contact Us</h3>
                        <form action="/aboutus/sendmail" method="post" novalidate>
                            @csrf
                            @foreach ([
                                ['name', 'Full Name', 'text', 'Name'],
                                ['email', 'Email', 'email', 'Email'],
                                ['subject', 'Subject', 'text', 'Subject'],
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
                                <textarea name="message" id="message" rows="5" placeholder="Message"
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
        </div>
    </section>

    @if ($sponsors->isNotEmpty())
        <section class="about-partners" aria-labelledby="about-partners-title">
            <div class="container">
                <x-public.sticker tag="h2" size="sm" id="about-partners-title">Our Satisfied Partners</x-public.sticker>
                <div class="owl-carousel logo_active">
                    @foreach ($sponsors as $sponsor)
                        <img class="about-partners__logo" src="/assets/uploads/{{ $sponsor['image'] }}" alt="Logo sponsor" loading="lazy">
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @push('scripts')
        <script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('assets/js/sponsors.js') }}"></script>
        @if ($errors->any())
            <script>
                document.querySelector('.about-form [aria-invalid="true"]')?.focus();
            </script>
        @endif
    @endpush
</x-layouts.public>
