// Modern Luxury Slider
let heroSlides, heroIndicators, prevBtn, nextBtn;
let activeHeroSlide = 0;
let autoplayInterval;
let sliderInitialized = false;

function loadSlideImage(slide) {
    const bgPath = slide?.getAttribute('data-bg');
    if (!bgPath || slide.hasAttribute('data-loaded') || slide.getAttribute('data-loading') === 'true') {
        return;
    }

    slide.setAttribute('data-loading', 'true');

    const img = new Image();
    img.onload = () => {
        slide.style.backgroundImage = `url('${bgPath}')`;
        slide.style.backgroundPosition = 'center center';
        slide.style.backgroundSize = 'cover';
        slide.style.backgroundRepeat = 'no-repeat';
        slide.setAttribute('data-loaded', 'true');
        slide.removeAttribute('data-loading');
    };
    img.onerror = () => {
        slide.setAttribute('data-loaded', 'true');
        slide.removeAttribute('data-loading');
    };
    img.src = bgPath;
}

function preloadAdjacentSlides(index) {
    if (!heroSlides?.length) {
        return;
    }

    const adjacentIndexes = [
        (index + 1) % heroSlides.length,
        (index - 1 + heroSlides.length) % heroSlides.length,
    ];

    adjacentIndexes.forEach((slideIndex) => loadSlideImage(heroSlides[slideIndex]));
}

// Initialize slider elements
function initializeSlider() {
    if (sliderInitialized) {
        return;
    }

    heroSlides = Array.from(document.querySelectorAll('.hero-slide'));
    heroIndicators = Array.from(document.querySelectorAll('.hero-indicator'));
    prevBtn = document.querySelector('.hero-nav-prev');
    nextBtn = document.querySelector('.hero-nav-next');

    if (heroSlides.length === 0) return;

    sliderInitialized = true;

    // Setup event listeners
    setupSliderControls();
    setupAutoplay();
    loadSlideImage(heroSlides[0]);

    if ('requestIdleCallback' in window) {
        requestIdleCallback(() => preloadAdjacentSlides(activeHeroSlide));
    } else {
        setTimeout(() => preloadAdjacentSlides(activeHeroSlide), 1200);
    }
}

const activateHeroSlide = (index) => {
    if (index < 0 || index >= heroSlides.length) return;

    heroSlides.forEach((slide, current) => slide.classList.toggle('active', current === index));
    heroIndicators.forEach((indicator, current) => indicator.classList.toggle('active', current === index));
    activeHeroSlide = index;
    loadSlideImage(heroSlides[index]);
    preloadAdjacentSlides(index);
};

const nextSlide = () => {
    const nextIndex = (activeHeroSlide + 1) % heroSlides.length;
    activateHeroSlide(nextIndex);
};

const prevSlide = () => {
    const prevIndex = (activeHeroSlide - 1 + heroSlides.length) % heroSlides.length;
    activateHeroSlide(prevIndex);
};

function setupSliderControls() {
    // Indicator clicks
    if (heroIndicators.length > 0) {
        heroIndicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => activateHeroSlide(index));
        });
    }

    // Navigation buttons
    if (prevBtn) {
        prevBtn.addEventListener('click', prevSlide);
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', nextSlide);
    }

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
        }
    });

    // Touch events for mobile
    let touchStartX = 0;
    let touchEndX = 0;

    const sliderContainer = document.querySelector('.hero-slider-container');
    if (sliderContainer) {
        sliderContainer.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        sliderContainer.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe(touchStartX, touchEndX);
        });
    }

    function handleSwipe(startX, endX) {
        const swipeThreshold = 50;
        const diff = startX - endX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                nextSlide(); // Swipe left, go to next slide
            } else {
                prevSlide(); // Swipe right, go to previous slide
            }
        }
    }
}

function setupAutoplay() {
    // Clear any existing interval
    if (autoplayInterval) {
        clearInterval(autoplayInterval);
    }

    // Start new autoplay
    if (heroSlides.length > 1) {
        const startAutoplay = () => {
            autoplayInterval = setInterval(nextSlide, 6000);
        };

        const stopAutoplay = () => {
            clearInterval(autoplayInterval);
        };

        // Pause on hover
        const sliderContainer = document.querySelector('.hero-slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoplay);
            sliderContainer.addEventListener('mouseleave', startAutoplay);
        }

        // Start autoplay
        startAutoplay();
    }
}

// Tab functionality
function setupTabFunctionality() {
    const tabButtons = Array.from(document.querySelectorAll('.tab-button'));
    const tabPanels = Array.from(document.querySelectorAll('.tab-panel'));
    
    if (tabButtons.length === 0) return;
    
    tabButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const target = button.dataset.tab;
            if (!target) return;

            tabButtons.forEach((item) => item.classList.toggle('is-active', item === button));
            tabPanels.forEach((panel) => panel.classList.toggle('is-active', panel.dataset.panel === target));
        });
    });
}

// Counter Animation for Stats
const animateCounter = (element, target, duration = 2000) => {
    const start = 0;
    const increment = target / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current).toLocaleString();
    }, 16);
};

// Intersection Observer for Stats
function setupStatsCounter() {
    const statsSection = document.querySelector('.stats-ribbon-grid') || document.querySelector('.luxury-stats-container');
    if (!statsSection) return;
    
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumbers = entry.target.querySelectorAll('.stat-number');
                statNumbers.forEach(stat => {
                    const target = parseInt(stat.getAttribute('data-target'));
                    if (target && !isNaN(target)) {
                        animateCounter(stat, target);
                    }
                });
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    statsObserver.observe(statsSection);
}

// Smooth scroll for anchor links
function setupSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offsetTop = target.offsetTop - 80; // Account for fixed header
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
}

function setupMobileMenu() {
    const mobileToggle = document.querySelector('.nav-mobile-toggle');
    const mobileDrawer = document.querySelector('.nav-mobile-drawer');
    const mobileBackdrop = document.querySelector('.nav-mobile-backdrop');
    const mobileClose = document.querySelector('.nav-mobile-close');
    const mobileCollegesToggle = document.querySelector('.nav-mobile-colleges-toggle');
    const mobileCollegesList = document.querySelector('.nav-mobile-colleges-list');
    const mobileDeanshipsToggle = document.querySelector('.nav-mobile-deanships-toggle');
    const mobileDeanshipsList = document.querySelector('.nav-mobile-deanships-list');
    const mobileAdminsToggle = document.querySelector('.nav-mobile-admins-toggle');
    const mobileAdminsList = document.querySelector('.nav-mobile-admins-list');
    const mobileSearchBtn = document.querySelector('.nav-mobile-search-btn');
    const desktopMegaToggle = document.querySelector('.nav-mega-toggle');
    const desktopMegaItem = document.querySelector('.nav-desktop-item-mega');

    const setDrawerState = (expanded) => {
        if (!mobileToggle || !mobileDrawer || !mobileBackdrop) return;

        mobileToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        mobileDrawer.classList.toggle('is-open', expanded);
        mobileDrawer.hidden = !expanded;
        mobileBackdrop.hidden = !expanded;
    };

    const closeDesktopMega = () => {
        if (!desktopMegaToggle || !desktopMegaItem) return;
        desktopMegaToggle.setAttribute('aria-expanded', 'false');
        desktopMegaItem.classList.remove('is-open');
    };

    const syncNavigationMode = () => {
        const mobile = window.innerWidth <= 1024;

        if (mobileToggle) {
            mobileToggle.hidden = !mobile;
        }

        if (mobileDrawer) {
            mobileDrawer.hidden = true;
            mobileDrawer.classList.remove('is-open');
        }

        if (mobileBackdrop) {
            mobileBackdrop.hidden = true;
        }

        if (mobileToggle) {
            mobileToggle.setAttribute('aria-expanded', 'false');
        }

        closeDesktopMega();
    };

    if (mobileToggle && mobileDrawer && mobileBackdrop && mobileClose) {
        mobileToggle.addEventListener('click', () => {
            const expanded = mobileToggle.getAttribute('aria-expanded') === 'true';
            setDrawerState(!expanded);
        });

        mobileClose.addEventListener('click', () => setDrawerState(false));
        mobileBackdrop.addEventListener('click', () => setDrawerState(false));
    }

    if (mobileSearchBtn && mobileDrawer) {
        mobileSearchBtn.addEventListener('click', () => {
            setDrawerState(true);
            setTimeout(() => {
                const searchInput = mobileDrawer.querySelector('.nav-mobile-search-input');
                if (searchInput) {
                    searchInput.focus();
                }
            }, 250);
        });
    }

    const bindMobileToggle = (btn, list) => {
        if (!btn || !list) return;
        btn.addEventListener('click', () => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            btn.textContent = expanded ? '+' : '-';
            list.hidden = expanded;
        });
    };

    bindMobileToggle(mobileCollegesToggle, mobileCollegesList);
    bindMobileToggle(mobileDeanshipsToggle, mobileDeanshipsList);
    bindMobileToggle(mobileAdminsToggle, mobileAdminsList);

    if (desktopMegaToggle && desktopMegaItem) {
        desktopMegaToggle.addEventListener('click', () => {
            const expanded = desktopMegaToggle.getAttribute('aria-expanded') === 'true';
            desktopMegaToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            desktopMegaItem.classList.toggle('is-open', !expanded);
        });

        document.addEventListener('click', (event) => {
            if (!desktopMegaItem.contains(event.target)) {
                closeDesktopMega();
            }
        });
    }

    window.addEventListener('resize', syncNavigationMode);
    syncNavigationMode();
}

// Parallax effect - Optimized
function setupParallax() {
    let ticking = false;
    const heroSection = document.querySelector('.luxury-hero-section');
    const floatingElements = document.querySelectorAll('.floating-element');
    
    function updateParallax() {
        const scrolled = window.pageYOffset;
        
        if (heroSection) {
            heroSection.style.transform = `translateY(${scrolled * 0.3}px)`;
        }
        
        floatingElements.forEach((element, index) => {
            const speed = 0.1 + (index * 0.05);
            element.style.transform = `translateY(${scrolled * speed}px)`;
        });
        
        ticking = false;
    }
    
    function requestTick() {
        if (!ticking) {
            requestAnimationFrame(updateParallax);
            ticking = true;
        }
    }
    
    window.addEventListener('scroll', requestTick, { passive: true });
}

// Reveal animations - Optimized
function setupRevealAnimations() {
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -30px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Apply animations to elements
    const elements = document.querySelectorAll('.section, .college-card, .feed-card, .manifesto-card, .stat-card, .luxury-stats-section');
    elements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
}

// Loading states for images
function setupImageLoading() {
    document.querySelectorAll('img').forEach(img => {
        if (img.complete) {
            img.style.opacity = '1';
            return;
        }

        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s ease';
        
        img.addEventListener('load', function() {
            this.style.opacity = '1';
        });
        
        img.addEventListener('error', function() {
            this.style.opacity = '0.5';
        });
    });
}

// Utility: Throttle function
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Utility: Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Initialize all functionality
function initializeAll() {
    initializeSlider();
    setupMobileMenu();
    setupTabFunctionality();
    setupStatsCounter();
    setupSmoothScroll();
    setupParallax();
    setupRevealAnimations();
    setupImageLoading();
    setupStickyHeader();
    setupUserDropdown();
    initCollegesDropdownFilter();
    initCollegesCarousel();
}

// Sticky header scroll listener
function setupStickyHeader() {
    const header = document.querySelector('.site-header-modern');
    if (!header) return;

    const onScroll = () => {
        if (window.scrollY > 40) {
            header.classList.add('is-scrolled');
        } else {
            header.classList.remove('is-scrolled');
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// User dropdown profile toggle
function setupUserDropdown() {
    const userPill = document.querySelector('.nav-user-pill');
    const userDropdown = document.querySelector('.nav-user-dropdown');
    if (!userPill || !userDropdown) return;

    userPill.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('is-open');
    });

    document.addEventListener('click', (e) => {
        if (!userDropdown.contains(e.target) && !userPill.contains(e.target)) {
            userDropdown.classList.remove('is-open');
        }
    });
}

// Colleges, Deanships, and Administrations dropdown live search filter
function initCollegesDropdownFilter() {
    const setupFilter = (inputId, listId, emptyId) => {
        const searchInput = document.getElementById(inputId);
        const list = document.getElementById(listId);
        const emptyMsg = document.getElementById(emptyId);
        if (!searchInput || !list) return;

        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;
            const items = list.querySelectorAll('.ncd-list-item');
            items.forEach(item => {
                const searchData = (item.getAttribute('data-search') || '').toLowerCase();
                const isMatch = !query || searchData.includes(query);
                item.style.display = isMatch ? 'flex' : 'none';
                if (isMatch) visibleCount++;
            });

            if (emptyMsg) {
                emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        });

        // Prevent closing dropdown when typing/clicking inside search box
        searchInput.addEventListener('click', (e) => e.stopPropagation());
        searchInput.addEventListener('keydown', (e) => e.stopPropagation());
    };

    // 1. Colleges Filter
    setupFilter('ncd-quick-search', 'ncd-colleges-list', 'ncd-empty-msg');
    // 2. Deanships Filter
    setupFilter('ncd-quick-search-deanships', 'ncd-deanships-list', 'ncd-empty-deanships-msg');
    // 3. Administrations Filter
    setupFilter('ncd-quick-search-admins', 'ncd-admins-list', 'ncd-empty-admins-msg');
}

// Homepage Interactive Carousels (Colleges, Deanships & Administrations) with Auto-Scroll
function initSectionCarousel({ trackId, prevBtnId, nextBtnId, counterId, progressFillId, autoScrollMs = 4500 }) {
    const track = document.getElementById(trackId);
    const prevBtn = document.getElementById(prevBtnId);
    const nextBtn = document.getElementById(nextBtnId);
    const counterCurrent = document.getElementById(counterId);
    const progressFill = document.getElementById(progressFillId);

    if (!track) return;
    const cards = Array.from(track.querySelectorAll('.colleges-carousel-card'));
    if (!cards.length) return;

    let currentIndex = 0;
    let isPaused = false;
    let autoTimer = null;

    const isRtl = () => document.documentElement.dir === 'rtl' || getComputedStyle(track).direction === 'rtl';

    const updateControls = () => {
        const trackRect = track.getBoundingClientRect();
        const rtl = isRtl();

        let minDiff = Infinity;
        let activeIdx = 0;

        cards.forEach((card, idx) => {
            const cardRect = card.getBoundingClientRect();
            const diff = rtl
                ? Math.abs(trackRect.right - cardRect.right)
                : Math.abs(cardRect.left - trackRect.left);

            if (diff < minDiff) {
                minDiff = diff;
                activeIdx = idx;
            }
        });

        currentIndex = activeIdx;

        if (counterCurrent) {
            counterCurrent.textContent = (currentIndex + 1);
        }

        if (progressFill) {
            const percent = ((currentIndex + 1) / cards.length) * 100;
            progressFill.style.width = `${Math.min(100, Math.max(10, percent))}%`;
        }

        if (prevBtn) {
            prevBtn.disabled = (currentIndex === 0);
        }
        if (nextBtn) {
            nextBtn.disabled = (currentIndex >= cards.length - 1);
        }
    };

    const scrollToIndex = (index) => {
        if (index < 0 || index >= cards.length) return;
        currentIndex = index;
        const trackRect = track.getBoundingClientRect();
        const cardRect = cards[index].getBoundingClientRect();
        const delta = isRtl()
            ? (cardRect.right - trackRect.right)
            : (cardRect.left - trackRect.left);

        track.scrollBy({
            left: delta,
            behavior: 'smooth'
        });
        setTimeout(updateControls, 380);
    };

    const startAutoScroll = () => {
        if (autoTimer) clearInterval(autoTimer);
        if (!autoScrollMs || cards.length <= 1) return;

        autoTimer = setInterval(() => {
            if (isPaused || document.hidden) return;
            // Skip if all cards fit within viewport
            if (track.scrollWidth <= track.clientWidth + 6) return;

            const rtl = isRtl();
            const atEnd = rtl
                ? (Math.abs(track.scrollLeft) + track.clientWidth >= track.scrollWidth - 10)
                : (track.scrollLeft + track.clientWidth >= track.scrollWidth - 10);

            if (atEnd || currentIndex >= cards.length - 1) {
                scrollToIndex(0);
            } else {
                scrollToIndex(currentIndex + 1);
            }
        }, autoScrollMs);
    };

    const resetAutoScroll = () => {
        startAutoScroll();
    };

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                scrollToIndex(currentIndex - 1);
                resetAutoScroll();
            }
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            if (currentIndex < cards.length - 1) {
                scrollToIndex(currentIndex + 1);
                resetAutoScroll();
            }
        });
    }

    // Pause on hover/touch for comfortable reading & manual scrollbar dragging
    const container = track.closest('section') || track;
    container.addEventListener('mouseenter', () => { isPaused = true; });
    container.addEventListener('mouseleave', () => { isPaused = false; });
    track.addEventListener('touchstart', () => { isPaused = true; }, { passive: true });
    track.addEventListener('touchend', () => {
        setTimeout(() => { isPaused = false; }, 1500);
    }, { passive: true });

    let scrollTimeout;
    track.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(updateControls, 60);
    }, { passive: true });

    // Initial update & start auto-scroll
    updateControls();
    startAutoScroll();
}

function initCollegesCarousel() {
    // 1. Colleges Carousel
    initSectionCarousel({
        trackId: 'colleges-carousel-track',
        prevBtnId: 'colleges-nav-prev',
        nextBtnId: 'colleges-nav-next',
        counterId: 'colleges-active-num',
        progressFillId: 'colleges-progress-fill',
        autoScrollMs: 4000
    });

    // 2. Deanships Carousel
    initSectionCarousel({
        trackId: 'deanships-carousel-track',
        prevBtnId: 'deanships-nav-prev',
        nextBtnId: 'deanships-nav-next',
        counterId: 'deanships-active-num',
        progressFillId: 'deanships-progress-fill',
        autoScrollMs: 4500
    });

    // 3. Administrations Carousel
    initSectionCarousel({
        trackId: 'admins-carousel-track',
        prevBtnId: 'admins-nav-prev',
        nextBtnId: 'admins-nav-next',
        counterId: 'admins-active-num',
        progressFillId: 'admins-progress-fill',
        autoScrollMs: 4200
    });
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeAll);
} else {
    initializeAll();
}
