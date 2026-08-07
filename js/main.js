// =============================================
// Heritage Crest Publishing — Main JS
// =============================================

function domReady(callback) {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
}

domReady(function () {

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
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // Sticky header shadow & Back-to-top on scroll (Throttled via requestAnimationFrame)
    const header = document.getElementById('siteHeader');
    const backToTop = document.getElementById('backToTop');
    let ticking = false;

    if (header || backToTop) {
        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(function () {
                    const scrollY = window.scrollY;
                    if (header) header.classList.toggle('scrolled', scrollY > 50);
                    if (backToTop) backToTop.classList.toggle('show', scrollY > 400);
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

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
            if (nav && nav.classList.contains('show') && typeof bootstrap !== 'undefined') {
                const collapseInstance = bootstrap.Collapse.getInstance(nav) || new bootstrap.Collapse(nav);
                collapseInstance.hide();
            }
        });
    });

  

    // Sponsor Slick Slider Init
    if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        jQuery('.sponsor-slider').slick({
            slidesToShow: 6,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            speed: 8000,
            cssEase: 'linear',
            infinite: true,
            dots: false,
            arrows: false,
            pauseOnHover: false,
            pauseOnFocus: false,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 6
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 4
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });
    }
      // Pure JS Tab Switcher
document.querySelectorAll('.tab-btn').forEach(button => {
  button.addEventListener('click', () => {
    const targetId = button.getAttribute('data-target');

    // Toggle active state for tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    button.classList.add('active');

    // Toggle active state for content panes
    document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
    document.getElementById(targetId).classList.add('active');
  });
});

});