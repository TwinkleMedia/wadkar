function sendWhatsapp() {
    var phone = "9082332551";
    var message = "Hello, Want to Know More About Your Services";
    var url = "https://wa.me/" + phone + "?text=" + encodeURIComponent(message);
    window.open(url, "_blank");
}

// Mobile Menu Toggle
function toggleMenu() {
    const navLinks = document.getElementById('navLinks');
    navLinks.classList.toggle('active');
}

function closeMenu() {
    const navLinks = document.getElementById('navLinks');
    navLinks.classList.remove('active');
}

// ─── Hero Slider ───────────────────────────────────────────────────────────────
let heroTexts = [
    "BDD Chawl",
    "Hiranandani Fortune City Panvel",
    "Piramal Vaikunth",
    "Amazon Data Center",
    "Prestigious BDD Chawl Redevelopment Project (Dadar)",
    "Navi Mumbai International Airport",
];
let currentHero = 0;

function nextSlide() {
    currentHero = (currentHero + 1) % heroTexts.length;
    updateHeroSlide();
}

function prevSlide() {
    currentHero = (currentHero - 1 + heroTexts.length) % heroTexts.length;
    updateHeroSlide();
}

function updateHeroSlide() {
    const heroSection = document.querySelector('.hero');
    const heroH1 = document.querySelector('.hero h1');
    if (!heroSection || !heroH1) return;

    heroH1.style.opacity = '0';
    setTimeout(() => {
        heroH1.textContent = heroTexts[currentHero];
        heroSection.className = 'hero slide-' + (currentHero + 1);
        setTimeout(() => { heroH1.style.opacity = '1'; }, 50);
    }, 300);
}

let heroInterval = setInterval(nextSlide, 5000);
document.querySelectorAll('.hero-nav button').forEach(button => {
    button.addEventListener('click', () => {
        clearInterval(heroInterval);
        heroInterval = setInterval(nextSlide, 5000);
    });
});

// ─── Projects Carousel (FIXED) ─────────────────────────────────────────────────
(function () {
    const track    = document.getElementById('sliderTrack');
    const outer    = document.getElementById('sliderOuter');
    const btnPrev  = document.getElementById('btnPrev');
    const btnNext  = document.getElementById('btnNext');
    const dotsWrap = document.getElementById('dotsWrap');
    const cards    = Array.from(track.children);
    const total    = cards.length;
    const GAP      = 18; // must match CSS gap

    let current  = 0;   // current card index
    let visible  = getVisible();
    let maxIndex = total - visible;

    function getVisible() {
        const w = window.innerWidth;
        if (w <= 560) return 1;
        if (w <= 900) return 2;
        return 3;
    }

    /* ─── Dots: one dot per page (group of visible cards) ─── */
    function buildDots() {
        dotsWrap.innerHTML = '';
        const pages = Math.ceil(total / visible);
        for (let i = 0; i < pages; i++) {
            const d = document.createElement('button');
            d.className = 'dot';
            d.setAttribute('aria-label', 'Page ' + (i + 1));
            d.addEventListener('click', () => goTo(i * visible));
            dotsWrap.appendChild(d);
        }
    }

    function updateDots() {
        const page = Math.floor(current / visible);
        Array.from(dotsWrap.children).forEach((d, i) =>
            d.classList.toggle('active', i === page)
        );
    }

    /* ─── Go to card index ─── */
    function goTo(i) {
        current  = Math.max(0, Math.min(i, maxIndex));

        // Each card is: (container width - gaps) / visible wide
        const cardW = cards[0].offsetWidth;
        const shift = current * (cardW + GAP);

        track.style.transform = `translateX(-${shift}px)`;

        btnPrev.style.opacity  = current <= 0        ? '0.35' : '1';
        btnNext.style.opacity  = current >= maxIndex ? '0.35' : '1';

        updateDots();
    }

    btnPrev.addEventListener('click', () => goTo(current - 1));
    btnNext.addEventListener('click', () => goTo(current + 1));

    /* ─── Touch / swipe ─── */
    let touchX = 0;
    outer.addEventListener('touchstart', e => {
        touchX = e.changedTouches[0].clientX;
    }, { passive: true });
    outer.addEventListener('touchend', e => {
        const diff = touchX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 40) goTo(current + (diff > 0 ? 1 : -1));
    });

    /* ─── Resize ─── */
    window.addEventListener('resize', () => {
        const nv = getVisible();
        if (nv !== visible) {
            visible  = nv;
            maxIndex = total - visible;
            if (current > maxIndex) current = maxIndex;
            buildDots();
        }
        goTo(current);
    });

    /* ─── Init ─── */
    buildDots();
    goTo(0);
})();

// ─── Init ──────────────────────────────────────────────────────────────────────
window.addEventListener('load', () => {
    createDots();
    updateCarousel();
    startAutoCarousel();

    // Fade-in body
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s';
        document.body.style.opacity = '1';
    }, 100);
});

// Recalculate on resize (debounced)
let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        currentProjectIndex = 0;
        createDots();
        updateCarousel();
    }, 200);
});

// ─── Testimonials infinite scroll clone ───────────────────────────────────────
const testimonialsTrack = document.getElementById('testimonialsTrack1');
if (testimonialsTrack) {
    Array.from(testimonialsTrack.children).forEach(card => {
        testimonialsTrack.appendChild(card.cloneNode(true));
    });
}

// ─── Smooth Scrolling ──────────────────────────────────────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});