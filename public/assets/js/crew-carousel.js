(function () {
    var slider = document.getElementById('crew-slider');
    if (!slider) {
        return;
    }

    var cards = Array.prototype.slice.call(slider.children);
    var prev = document.querySelector('[data-crew-prev]');
    var next = document.querySelector('[data-crew-next]');
    var dotsBox = document.querySelector('[data-crew-dots]');
    var dots = [];

    function step() {
        var card = cards[0];
        if (!card) {
            return slider.clientWidth;
        }
        var gap = parseFloat(getComputedStyle(slider).columnGap) || 0;
        return card.getBoundingClientRect().width + gap;
    }

    function activeIndex() {
        return Math.min(cards.length - 1, Math.round(slider.scrollLeft / step()));
    }

    function render() {
        var index = activeIndex();
        var atEnd = slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 2;
        if (atEnd) {
            index = cards.length - 1;
        }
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
            next.disabled = atEnd;
        }
    }

    function goTo(index) {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        slider.scrollTo({ left: index * step(), behavior: reduce ? 'auto' : 'smooth' });
    }

    if (dotsBox) {
        cards.forEach(function (_, i) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'home-crew__dot';
            dot.setAttribute('aria-label', 'Crew ' + (i + 1));
            dot.addEventListener('click', function () { goTo(i); });
            dotsBox.appendChild(dot);
            dots.push(dot);
        });
    }

    if (prev) {
        prev.addEventListener('click', function () { goTo(Math.max(0, activeIndex() - 1)); });
    }
    if (next) {
        next.addEventListener('click', function () { goTo(Math.min(cards.length - 1, activeIndex() + 1)); });
    }
    slider.addEventListener('scroll', function () { window.requestAnimationFrame(render); }, { passive: true });
    slider.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight') { event.preventDefault(); goTo(Math.min(cards.length - 1, activeIndex() + 1)); }
        if (event.key === 'ArrowLeft') { event.preventDefault(); goTo(Math.max(0, activeIndex() - 1)); }
    });
    window.addEventListener('resize', render);
    render();
})();
