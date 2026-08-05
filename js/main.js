// =============================================
// Heritage Crest Publishing — Main JS
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // AOS Init
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 80
        });
    }

    // GSAP + ScrollTrigger
    if (typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // Sticky header shadow on scroll
    const header = document.getElementById('siteHeader');
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', function () {
        const scrolled = window.scrollY > 50;
        if (header) header.classList.toggle('scrolled', scrolled);
        if (backToTop) backToTop.classList.toggle('show', window.scrollY > 400);
    });

    // Back to top
    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Collapse mobile nav on link click
    document.querySelectorAll('#mainNav .nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            const nav = document.getElementById('mainNav');
            if (nav && nav.classList.contains('show')) {
                new bootstrap.Collapse(nav).hide();
            }
        });
    });

});
