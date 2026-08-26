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

    const preloader = document.getElementById('pagePreloader');
    if (preloader) {
        window.addEventListener('load', function () {
            preloader.classList.add('is-hidden');
            setTimeout(function () {
                preloader.remove();
            }, 750);
        });

        setTimeout(function () {
            if (!preloader.classList.contains('is-hidden')) {
                preloader.classList.add('is-hidden');
                setTimeout(function () {
                    preloader.remove();
                }, 750);
            }
        }, 2200);
    }

    // AOS Init
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 600,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60,
            delay: 0,
            throttleDelay: 99,
            mirror: false,
            anchorPlacement: 'top-center'
        });
    }

    // GSAP + ScrollTrigger
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        ScrollTrigger.defaults({
            toggleActions: 'play none none none'
        });

        ScrollTrigger.addEventListener('refresh', function () {
            if (typeof AOS !== 'undefined') {
                AOS.refresh();
            }
        });
    }

    function initSplitWordAnimations() {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
            return;
        }

        document.querySelectorAll('.gsap-split-words').forEach(function (element) {
            if (element.dataset.splitInitialized === 'true') {
                return;
            }

            element.dataset.splitInitialized = 'true';

            const originalText = element.textContent.trim();
            if (!originalText) {
                return;
            }

            const words = originalText.split(/(\s+)/).filter(function (part) {
                return part.length > 0;
            });

            const wrappedHTML = words.map(function (part) {
                if (/^\s+$/.test(part)) {
                    return part;
                }
                return '<span class="split-word">' + part + '</span>';
            }).join('');

            element.innerHTML = wrappedHTML;

            const wordElements = element.querySelectorAll('.split-word');
            gsap.set(wordElements, {
                opacity: 0,
                y: 34,
                willChange: 'transform, opacity'
            });

            ScrollTrigger.create({
                trigger: element,
                start: 'top 85%',
                once: false,
                onEnter: function () {
                    gsap.to(wordElements, {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: 'power3.out',
                        stagger: 0.06
                    });
                },
                onLeaveBack: function () {
                    gsap.set(wordElements, {
                        opacity: 0,
                        y: 34
                    });
                }
            });
        });
    }

    initSplitWordAnimations();

    // Cursor pointer
    const cursor1 = document.querySelector('.cursor1');
    const cursor2 = document.querySelector('.cursor2');

    if (cursor1 && cursor2) {
        let mouseX = window.innerWidth / 2;
        let mouseY = window.innerHeight / 2;

        function updateCursorPosition() {
            cursor1.style.transform = 'translate(' + mouseX + 'px, ' + mouseY + 'px) translate(-50%, -50%)';
            cursor2.style.transform = 'translate(' + mouseX + 'px, ' + mouseY + 'px) translate(-50%, -50%)';
        }

        function handleMouseMove(e) {
            mouseX = e.clientX;
            mouseY = e.clientY;
            cursor1.classList.add('is-visible');
            cursor2.classList.add('is-visible');
        }

        window.addEventListener('mousemove', handleMouseMove);
        window.addEventListener('mousemove', updateCursorPosition);

        document.querySelectorAll('a, button, input, textarea, .btn, .nav-link, .slick-arrow, .accordion-button, h1, h2, h3, h4, h5, h6, p, span').forEach(function (element) {
            element.addEventListener('mouseenter', function () {
                cursor1.classList.add('is-hovered');
                cursor2.classList.add('is-hovered');
            });
            element.addEventListener('mouseleave', function () {
                cursor1.classList.remove('is-hovered');
                cursor2.classList.remove('is-hovered');
            });
        });

        document.addEventListener('mouseleave', function () {
            cursor1.classList.remove('is-visible');
            cursor2.classList.remove('is-visible');
        });

        updateCursorPosition();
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

    // Mobile Menu
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileMenuClose = document.getElementById('mobileMenuClose');
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    const mobileMenu = document.getElementById('mobileMenu');

    function setToggleIcon(isOpen) {
        if (!mobileMenuToggle) return;
        const icon = mobileMenuToggle.querySelector('i');
        if (!icon) return;
        icon.classList.toggle('fa-bars', !isOpen);
        icon.classList.toggle('fa-times', isOpen);
    }

    function openMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.add('active');
        if (mobileMenuOverlay) mobileMenuOverlay.classList.add('active');
        document.body.classList.add('mobile-menu-open');
        if (mobileMenuToggle) mobileMenuToggle.setAttribute('aria-expanded', 'true');
        setToggleIcon(true);
    }

    function closeMobileMenu() {
        if (!mobileMenu) return;
        mobileMenu.classList.remove('active');
        if (mobileMenuOverlay) mobileMenuOverlay.classList.remove('active');
        document.body.classList.remove('mobile-menu-open');
        if (mobileMenuToggle) mobileMenuToggle.setAttribute('aria-expanded', 'false');
        setToggleIcon(false);
    }

    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function () {
            if (mobileMenu.classList.contains('active')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        if (mobileMenuClose) {
            mobileMenuClose.addEventListener('click', closeMobileMenu);
        }

        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', closeMobileMenu);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeMobileMenu();
        });

        // Close menu when a plain nav link is clicked (not the services submenu toggle)
        mobileMenu.querySelectorAll('.mobile-nav-list > .nav-item > .nav-link, .mobile-dropdown-menu a').forEach(function (link) {
            link.addEventListener('click', closeMobileMenu);
        });

        // Services submenu accordion toggle
        mobileMenu.querySelectorAll('.mobile-dropdown-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const parent = btn.closest('.mobile-dropdown-has-menu');
                if (!parent) return;
                const isOpen = parent.classList.toggle('active');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        });

        // Reset state if resized up to desktop nav breakpoint
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1200) {
                closeMobileMenu();
            }
        });
    }



  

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
        jQuery('#bookServicesSlider').slick({
            centerMode: true,
            centerPadding: '0px',
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: false,
            autoplaySpeed: 2000,
            speed: 400,
            infinite: true,
            dots: true,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev"></button>',
            nextArrow: '<button type="button" class="slick-next"></button>',
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 1,
                        centerPadding: '110px',
                        centerMode: true
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                         slidesToShow: 1,
                         centerPadding: '84px',
                    }
                },
                {
                    breakpoint: 575,
                    settings: {
                         slidesToShow: 1,
                         centerPadding: '50px',
                    }
                }
            ]
            });
        jQuery('#testimonial_slider').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            speed: 300,
            infinite: true,
            dots: true,
            arrows: false,
            pauseOnHover: false,
            pauseOnFocus: false,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
        jQuery('.trusted-slider').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            speed: 300,
            infinite: true,
            dots: false,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-arrow-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fas fa-arrow-right"></i></button>',
            pauseOnHover: false,
            pauseOnFocus: false,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        centerMode: true,
                        centerPadding: '40px',
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1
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