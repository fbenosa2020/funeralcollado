document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.menu-toggle');
    var nav = document.getElementById('primary-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            nav.classList.toggle('is-open', !open);
        });
    }

    var search = document.querySelector('[data-obituary-search]');
    var cards = Array.prototype.slice.call(document.querySelectorAll('[data-obituary-card]'));
    var yearFilter = document.querySelector('[data-obituary-year]');
    function filterObituaries() {
        var term = search ? search.value.trim().toLowerCase() : '';
        var year = yearFilter ? yearFilter.value : '';
        cards.forEach(function (card) {
            var matchesText = card.getAttribute('data-search').indexOf(term) !== -1;
            var matchesYear = !year || card.getAttribute('data-year') === year;
            card.hidden = !(matchesText && matchesYear);
        });
    }
    if (search) search.addEventListener('input', filterObituaries);
    if (yearFilter) yearFilter.addEventListener('change', filterObituaries);

    document.querySelectorAll('[data-obituary-carousel]').forEach(function (carousel) {
        var track = carousel.querySelector('[data-obituary-carousel-track]');
        var slides = Array.prototype.slice.call(carousel.querySelectorAll('[data-obituary-carousel-slide]'));
        var dots = carousel.querySelector('[data-obituary-carousel-dots]');
        var previous = carousel.querySelector('[data-obituary-carousel-previous]');
        var next = carousel.querySelector('[data-obituary-carousel-next]');
        if (!track || slides.length < 2 || !dots) return;

        var current = 0;
        var timer = null;
        var paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        slides.forEach(function (slide, index) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Show obituary photo ' + (index + 1));
            dot.addEventListener('click', function () {
                showSlide(index);
            });
            dots.appendChild(dot);
        });

        var indicators = Array.prototype.slice.call(dots.querySelectorAll('button'));

        function updateSlide() {
            track.style.transform = 'translateX(-' + (current * 100) + '%)';
            slides.forEach(function (slide, index) {
                slide.setAttribute('aria-hidden', String(index !== current));
            });
            indicators.forEach(function (dot, index) {
                dot.setAttribute('aria-current', String(index === current));
            });
        }

        function scheduleRotation() {
            window.clearInterval(timer);
            if (paused || document.hidden) return;
            timer = window.setInterval(function () {
                showSlide((current + 1) % slides.length);
            }, 5000);
        }

        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            updateSlide();
            scheduleRotation();
        }

        previous.addEventListener('click', function () { showSlide(current - 1); });
        next.addEventListener('click', function () { showSlide(current + 1); });
        carousel.addEventListener('mouseenter', function () {
            window.clearInterval(timer);
        });
        carousel.addEventListener('mouseleave', scheduleRotation);
        carousel.addEventListener('focusin', function () {
            window.clearInterval(timer);
        });
        carousel.addEventListener('focusout', scheduleRotation);
        carousel.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') showSlide(current - 1);
            if (event.key === 'ArrowRight') showSlide(current + 1);
        });
        document.addEventListener('visibilitychange', scheduleRotation);

        updateSlide();
        scheduleRotation();
    });

    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.getAttribute('data-confirm'))) event.preventDefault();
        });
    });

    document.querySelectorAll('[data-service-carousel]').forEach(function (carousel) {
        var track = carousel.querySelector('[data-carousel-track]');
        var slides = Array.prototype.slice.call(carousel.querySelectorAll('[data-carousel-slide]'));
        var dots = carousel.querySelector('[data-carousel-dots]');
        var previous = carousel.querySelector('[data-carousel-previous]');
        var next = carousel.querySelector('[data-carousel-next]');
        var toggle = carousel.querySelector('[data-carousel-toggle]');
        if (!track || !dots || slides.length < 2) return;

        var current = 0;
        var timer = null;
        var paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var hovered = false;
        var focused = false;

        slides.forEach(function (slide, index) {
            var dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Show service ' + (index + 1) + ': ' + slide.querySelector('h2').textContent);
            dot.addEventListener('click', function () {
                showSlide(index);
            });
            dots.appendChild(dot);
        });

        var indicators = Array.prototype.slice.call(dots.querySelectorAll('button'));

        function updateRotationControl() {
            toggle.textContent = paused ? 'Play' : 'Pause';
            toggle.setAttribute('aria-label', paused ? 'Start automatic slide rotation' : 'Pause automatic slide rotation');
        }

        function updateSlide() {
            track.style.transform = 'translateX(-' + (current * 100) + '%)';
            slides.forEach(function (slide, index) {
                slide.setAttribute('aria-hidden', String(index !== current));
                indicators[index].setAttribute('aria-current', String(index === current));
            });
        }

        function scheduleRotation() {
            window.clearInterval(timer);
            if (paused || hovered || focused || document.hidden) return;
            timer = window.setInterval(function () {
                showSlide((current + 1) % slides.length);
            }, 6000);
        }

        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            updateSlide();
            scheduleRotation();
        }

        previous.addEventListener('click', function () {
            showSlide(current - 1);
        });
        next.addEventListener('click', function () {
            showSlide(current + 1);
        });
        toggle.addEventListener('click', function () {
            paused = !paused;
            updateRotationControl();
            scheduleRotation();
        });
        carousel.addEventListener('mouseenter', function () {
            hovered = true;
            scheduleRotation();
        });
        carousel.addEventListener('mouseleave', function () {
            hovered = false;
            scheduleRotation();
        });
        carousel.addEventListener('focusin', function () {
            focused = true;
            scheduleRotation();
        });
        carousel.addEventListener('focusout', function (event) {
            focused = carousel.contains(event.relatedTarget);
            scheduleRotation();
        });
        carousel.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') showSlide(current - 1);
            if (event.key === 'ArrowRight') showSlide(current + 1);
        });
        document.addEventListener('visibilitychange', scheduleRotation);
        var motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (motionPreference.addEventListener) {
            motionPreference.addEventListener('change', function (event) {
                if (event.matches) {
                    paused = true;
                    updateRotationControl();
                    scheduleRotation();
                }
            });
        }

        carousel.classList.add('is-ready');
        updateSlide();
        updateRotationControl();
        scheduleRotation();
    });
});
