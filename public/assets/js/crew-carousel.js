(function () {
    var slider = document.getElementById('crew-slider');
    if (!slider) {
        return;
    }

    var cards = Array.prototype.slice.call(slider.children);
    var prev = document.querySelector('[data-crew-prev]');
    var next = document.querySelector('[data-crew-next]');
    var dotsBox = document.querySelector('[data-crew-dots]');
    var controls = document.querySelector('[data-crew-controls]');
    var dots = [];

    function maxScroll() {
        return Math.max(0, slider.scrollWidth - slider.clientWidth);
    }

    function fits() {
        return slider.scrollWidth <= slider.clientWidth + 2;
    }

    function pageCount() {
        if (fits() || slider.clientWidth === 0) {
            return 1;
        }
        return Math.max(1, Math.ceil(slider.scrollWidth / slider.clientWidth));
    }

    function step() {
        var card = cards[0];
        if (!card) {
            return slider.clientWidth;
        }
        var gap = parseFloat(getComputedStyle(slider).columnGap) || 0;
        return card.getBoundingClientRect().width + gap;
    }

    function activePage() {
        var pages = pageCount();
        var max = maxScroll();
        if (pages <= 1 || max <= 0) {
            return 0;
        }
        return Math.round((slider.scrollLeft / max) * (pages - 1));
    }

    function smooth() {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    }

    function goToPage(page) {
        var pages = pageCount();
        var left = pages <= 1 ? 0 : (page / (pages - 1)) * maxScroll();
        slider.scrollTo({ left: left, behavior: smooth() });
    }

    function nudge(direction) {
        slider.scrollBy({ left: direction * step(), behavior: smooth() });
    }

    function buildDots() {
        var pages = pageCount();
        if (!dotsBox || dots.length === pages) {
            return;
        }
        dotsBox.textContent = '';
        dots = [];
        for (var i = 0; i < pages; i++) {
            (function (page) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'home-crew__dot';
                dot.setAttribute('aria-label', 'Halaman ' + (page + 1));
                dot.addEventListener('click', function () { goToPage(page); });
                dotsBox.appendChild(dot);
                dots.push(dot);
            })(i);
        }
    }

    function render() {
        var single = fits();
        if (controls) {
            controls.hidden = single;
        }
        if (single) {
            return;
        }
        buildDots();
        var index = activePage();
        dots.forEach(function (dot, i) {
            dot.classList.toggle('is-active', i === index);
            if (i === index) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
        });
        if (prev) {
            prev.disabled = slider.scrollLeft <= 2;
        }
        if (next) {
            next.disabled = slider.scrollLeft >= maxScroll() - 2;
        }
    }

    if (prev) {
        prev.addEventListener('click', function () { nudge(-1); });
    }
    if (next) {
        next.addEventListener('click', function () { nudge(1); });
    }
    slider.addEventListener('scroll', function () { window.requestAnimationFrame(render); }, { passive: true });
    slider.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight') { event.preventDefault(); nudge(1); }
        if (event.key === 'ArrowLeft') { event.preventDefault(); nudge(-1); }
    });
    window.addEventListener('resize', render);
    window.addEventListener('load', render);
    render();
})();
