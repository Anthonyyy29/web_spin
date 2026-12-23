<x-public.layout active="crew" title="Our Crew — Spin The Radio FM">
    <x-public.page-header
        title="OUR CREW"
        :breadcrumbs="[['label' => 'Home', 'url' => '/home'], ['label' => 'Crew']]" />

    <section class="spin-band spin-band--cream">
        <div class="spin-container">
            @if ($crew->isNotEmpty())
                <div class="spin-grid-crew">
                    @foreach ($crew as $anggota)
                        <x-public.crew-card :crew="$anggota" :index="$loop->index" :interactive="true" />
                    @endforeach
                </div>
            @else
                <div class="spin-empty-card">Belum ada crew.</div>
            @endif
        </div>
    </section>

    {{-- Modal Profil Lengkap Anggota Crew --}}
    <div id="crewProfileModal" data-crew-modal class="spin-crew-modal-backdrop is-hidden" role="dialog" aria-modal="true" aria-labelledby="crewModalName">
        <div class="spin-crew-modal" data-crew-modal-dialog>
            <button type="button" data-crew-modal-close aria-label="Tutup profil" class="spin-crew-modal__close">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12" />
                </svg>
            </button>

            <div class="spin-crew-modal__grid">
                {{-- Kiri: Foto Anggota --}}
                <div class="spin-crew-modal__media">
                    <img id="crewModalImage" src="" alt="" />
                </div>

                {{-- Kanan: Nama, Keterangan & Media Sosial --}}
                <div class="spin-crew-modal__body">
                    <div class="spin-crew-modal__badges">
                        <span id="crewModalRole" class="spin-crew-modal__role-badge"></span>
                        <span id="crewModalExtraRole" class="spin-crew-modal__extra-badge is-hidden"></span>
                    </div>

                    <h2 id="crewModalName" class="spin-crew-modal__name"></h2>

                    <p id="crewModalAbout" class="spin-crew-modal__about is-hidden"></p>

                    <div class="spin-crew-modal__socials">
                        {{-- Kiri: Instagram --}}
                        <div class="spin-crew-modal__social-col">
                            <span class="spin-crew-modal__social-label">Instagram</span>
                            <a id="crewModalInstagram" href="#" target="_blank" rel="noopener noreferrer" aria-label="Buka Instagram" class="spin-crew-modal__social-btn spin-crew-modal__social-btn--ig">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                                </svg>
                            </a>
                            <span id="crewModalInstagramEmpty" class="spin-crew-modal__social-empty is-hidden">Belum tersedia</span>
                        </div>

                        {{-- Kanan: LinkedIn --}}
                        <div class="spin-crew-modal__social-col">
                            <span class="spin-crew-modal__social-label">LinkedIn</span>
                            <a id="crewModalLinkedin" href="#" target="_blank" rel="noopener noreferrer" aria-label="Buka LinkedIn" class="spin-crew-modal__social-btn spin-crew-modal__social-btn--li">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                                    <rect width="4" height="12" x="2" y="9" />
                                    <circle cx="4" cy="4" r="2" />
                                </svg>
                            </a>
                            <span id="crewModalLinkedinEmpty" class="spin-crew-modal__social-empty is-hidden">Belum tersedia</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-public.layout>
