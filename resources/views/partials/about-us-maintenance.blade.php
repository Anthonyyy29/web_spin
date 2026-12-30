{{-- Section 1: Under Maintenance (Full-bleed Sky) --}}
<section class="spin-band spin-band--sky">
    <div class="spin-container">
        <div class="spin-maintenance-card">
            <img src="{{ asset('assets/ui/home/starburst-sky.svg') }}" alt="" aria-hidden="true" class="spin-maintenance-card__decor spin-maintenance-card__decor--tl" />
            <img src="{{ asset('assets/ui/home/starburst-orange.svg') }}" alt="" aria-hidden="true" class="spin-maintenance-card__decor spin-maintenance-card__decor--br" />

            <div class="spin-maintenance-card__content">
                <div class="spin-maintenance-card__icon" aria-hidden="true">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4.9 19.1C1 15.2 1 8.8 4.9 4.9" />
                        <path d="M7.8 16.2c-2.3-2.3-2.3-6.1 0-8.5" />
                        <circle cx="12" cy="12" r="2" fill="currentColor" />
                        <path d="M16.2 7.8c2.3 2.3 2.3 6.1 0 8.5" />
                        <path d="M19.1 4.9C23 8.8 23 15.1 19.1 19" />
                    </svg>
                </div>

                <span class="spin-pill spin-pill--pink spin-pill--m">SEDANG DIPERBARUI</span>

                <x-public.sticker text="UNDER MAINTENANCE" tone="yellow" size="m" tag="h2" class="spin-maintenance-card__title" />

                <p class="spin-maintenance-card__text">
                    Bagian profil Kabinet, Visi, dan Misi sedang dalam tahap pembaruan. Sementara itu, kamu tetap bisa mengenal crew kami atau menghubungi kami di bawah ini.
                </p>

                <div class="spin-maintenance-card__actions">
                    <x-public.pill href="/crew" tone="maroon" size="m">Lihat Crew</x-public.pill>
                    <x-public.pill href="#contact-us" tone="yellow" size="m">Hubungi Kami</x-public.pill>
                </div>
            </div>
        </div>
    </div>
</section>
