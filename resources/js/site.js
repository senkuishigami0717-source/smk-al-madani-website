/* =====================================================
   SMK AL-MADANI GARUT — Public site behaviour
   Server-rendered data, progressive enhancement only.
   ===================================================== */

import { initPasswordToggles } from './password-toggle';

const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

onReady(() => {
    initPasswordToggles();

    // ---------- Loading screen (home page only) ----------
    const loadingScreen = document.getElementById('loadingScreen');
    if (loadingScreen) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                loadingScreen.classList.add('hide');
                setTimeout(() => loadingScreen.remove(), 700);
            }, 1500);
        });
    }

    // ---------- Theme ----------
    const themeToggle = document.getElementById('themeToggle');
    const themeToggleMobile = document.getElementById('themeToggleMobile');
    const savedTheme = localStorage.getItem('theme');

    const setThemeIcon = (isDark) => {
        [themeToggle, themeToggleMobile].forEach((button) => {
            const icon = button?.querySelector('i');
            if (icon) icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
        });
    };

    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        setThemeIcon(true);
    }

    const toggleTheme = (button) => {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        setThemeIcon(isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');

        if (button) {
            button.style.transform = 'rotate(360deg) scale(1.2)';
            setTimeout(() => {
                button.style.transform = '';
            }, 400);
        }
    };

    themeToggle?.addEventListener('click', () => toggleTheme(themeToggle));
    themeToggleMobile?.addEventListener('click', () => toggleTheme(themeToggleMobile));

    // ---------- Mobile menu ----------
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuToggle && mobileMenu) {
        const setMenuIcon = (open) => {
            const icon = menuToggle.querySelector('i');
            if (icon) icon.className = open ? 'fas fa-times' : 'fas fa-bars';
        };

        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('open');
            setMenuIcon(mobileMenu.classList.contains('open'));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('open');
                setMenuIcon(false);
            });
        });
    }

    // ---------- Back to top ----------
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            backToTop.classList.toggle('show', window.scrollY > 500);
        }, { passive: true });

        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ---------- Scroll reveal ----------
    const revealElements = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -60px 0px' }
        );

        revealElements.forEach((element, index) => {
            element.style.transitionDelay = `${(index % 4) * 0.08}s`;
            revealObserver.observe(element);
        });
    } else {
        revealElements.forEach((element) => element.classList.add('visible'));
    }

    // ---------- Statistics counter ----------
    const statsSection = document.querySelector('.stats');
    const statValues = document.querySelectorAll('.stat-value');

    const animateNumbers = () => {
        statValues.forEach((element) => {
            const target = Number(element.dataset.target || 0);
            let current = 0;
            const increment = target / 60;

            if (target <= 0) {
                element.textContent = '0';
                return;
            }

            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target.toLocaleString('id-ID');
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current).toLocaleString('id-ID');
                }
            }, 25);
        });
    };

    if (statsSection && statValues.length > 0) {
        if ('IntersectionObserver' in window) {
            let animated = false;
            const statsObserver = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting && !animated) {
                            animateNumbers();
                            animated = true;
                        }
                    });
                },
                { threshold: 0.3 }
            );
            statsObserver.observe(statsSection);
        } else {
            animateNumbers();
        }
    }

    // ---------- Hero slider ----------
    const hero = document.querySelector('.hero');
    const heroDots = Array.from(document.querySelectorAll('.hero-dots .dot'));
    const fallbackHeroImages = ['images/hero-1.jpg', 'images/hero-2.jpg', 'images/hero-3.jpg'];
    const heroImages = heroDots.map((dot) => dot.dataset.bg).filter(Boolean);
    const slides = heroImages.length > 0 ? heroImages : fallbackHeroImages;
    let currentSlide = 0;

    if (hero && heroDots.length > 0) {
        const showSlide = (index) => {
            hero.style.backgroundImage = `url("${slides[index]}")`;
            heroDots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === index;
                dot.classList.toggle('active', isActive);
                if (isActive) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });
        };

        showSlide(0);

        setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }, 6000);

        heroDots.forEach((dot, index) => dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(index);
        }));
    }

    // ---------- Guru slider ----------
    const guruSlider = document.getElementById('guruSlider');
    const guruPrev = document.getElementById('guruPrev');
    const guruNext = document.getElementById('guruNext');

    if (guruSlider && guruPrev && guruNext) {
        const scrollAmount = 284;

        const updateGuruNav = () => {
            const maxScroll = guruSlider.scrollWidth - guruSlider.clientWidth;
            const atStart = guruSlider.scrollLeft <= 5;
            const atEnd = guruSlider.scrollLeft >= maxScroll - 5;

            guruPrev.style.opacity = atStart ? '0.4' : '1';
            guruPrev.style.pointerEvents = atStart ? 'none' : 'auto';
            guruNext.style.opacity = atEnd ? '0.4' : '1';
            guruNext.style.pointerEvents = atEnd ? 'none' : 'auto';
        };

        guruPrev.addEventListener('click', () => guruSlider.scrollBy({ left: -scrollAmount, behavior: 'smooth' }));
        guruNext.addEventListener('click', () => guruSlider.scrollBy({ left: scrollAmount, behavior: 'smooth' }));
        guruSlider.addEventListener('scroll', updateGuruNav, { passive: true });
        window.addEventListener('resize', updateGuruNav);
        updateGuruNav();

        let isDown = false;
        let startX = 0;
        let scrollStart = 0;

        guruSlider.addEventListener('mousedown', (event) => {
            isDown = true;
            guruSlider.style.cursor = 'grabbing';
            startX = event.pageX - guruSlider.offsetLeft;
            scrollStart = guruSlider.scrollLeft;
        });

        ['mouseleave', 'mouseup'].forEach((eventName) => {
            guruSlider.addEventListener(eventName, () => {
                isDown = false;
                guruSlider.style.cursor = 'grab';
            });
        });

        guruSlider.addEventListener('mousemove', (event) => {
            if (!isDown) return;
            event.preventDefault();
            const walk = (event.pageX - guruSlider.offsetLeft - startX) * 2;
            guruSlider.scrollLeft = scrollStart - walk;
        });

        guruSlider.style.cursor = 'grab';
    }

    // ---------- Gallery lightbox ----------
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightboxImg');
    const lightboxCaption = document.getElementById('lightboxCaption');

    const closeLightbox = () => {
        if (!lightbox) return;
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
    };

    if (lightbox && lightboxImage && lightboxCaption) {
        document.querySelectorAll('[data-lightbox]').forEach((item) => {
            item.addEventListener('click', () => {
                lightboxImage.src = item.dataset.lightbox;
                lightboxImage.alt = item.dataset.caption || '';
                lightboxCaption.textContent = item.dataset.caption || '';
                lightbox.classList.add('open');
                document.body.style.overflow = 'hidden';
            });
        });

        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox || event.target.closest('.lightbox-close')) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeLightbox();
        });
    }

    // ---------- Article sharing ----------
    document.querySelectorAll('[data-share]').forEach((link) => {
        link.addEventListener('click', async (event) => {
            event.preventDefault();
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);

            if (link.dataset.share === 'wa') {
                window.open(`https://wa.me/?text=${title}%20-%20${url}`, '_blank', 'noopener');
            } else if (link.dataset.share === 'fb') {
                window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'noopener');
            } else if (link.dataset.share === 'copy') {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    const original = link.innerHTML;
                    link.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                    setTimeout(() => {
                        link.innerHTML = original;
                    }, 1800);
                } catch {
                    alert('Gagal menyalin link.');
                }
            }
        });
    });
});

