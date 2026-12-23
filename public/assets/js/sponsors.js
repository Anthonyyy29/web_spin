/* Carousel logo sponsor (halaman About Us); aman bila .logo_active tidak ada */
function logo_carouselInit() {
    if (!window.jQuery || !jQuery.fn.owlCarousel) {
        return;
    }

    var $carousel = jQuery('.owl-carousel.logo_active');
    if (!$carousel.length) {
        return;
    }

    $carousel.owlCarousel({
        dots: false,
        loop: true,
        margin: 24,
        stagePadding: 2,
        smartSpeed: 1000,
        autoplay: true,
        autoplayTimeout: 1500,
        autoplayHoverPause: true,
        responsive: {
            0: { items: 2 },
            576: { items: 3 },
            768: { items: 4 },
            992: { items: 5 }
        }
    });
}

logo_carouselInit();
