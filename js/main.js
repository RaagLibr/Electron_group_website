/**
 * Electron Group - Main JavaScript (Vanilla JS)
 */

// Mobile Navigation Toggle Functions
let lastToggleTime = 0;
function toggleMenu(e) {
    if (e && e.stopPropagation) e.stopPropagation();
    const now = Date.now();
    if (now - lastToggleTime < 250) {
        return; // ignore rapid double invocation
    }
    lastToggleTime = now;

    const links = document.getElementById('navLinks');
    const button = document.querySelector('.menu-toggle') || document.getElementById('menuToggle');
    const backdrop = document.getElementById('navBackdrop');
    if (!links) return;

    const isOpen = links.classList.toggle('open');
    if (button) {
        button.classList.toggle('is-active', isOpen);
        button.setAttribute('aria-expanded', String(isOpen));
    }
    if (backdrop) {
        backdrop.classList.toggle('show', isOpen);
    }
    if (isOpen) {
        document.body.classList.add('mobile-nav-open');
    } else {
        document.body.classList.remove('mobile-nav-open');
    }
}

function closeMenu() {
    const links = document.getElementById('navLinks');
    const button = document.querySelector('.menu-toggle') || document.getElementById('menuToggle');
    const backdrop = document.getElementById('navBackdrop');

    if (links) {
        links.classList.remove('open');
    }
    if (button) {
        button.classList.remove('is-active');
        button.setAttribute('aria-expanded', 'false');
    }
    if (backdrop) {
        backdrop.classList.remove('show');
    }
    document.body.classList.remove('mobile-nav-open');

    // Close any opened mobile submenus
    document.querySelectorAll('.nav-item.has-dropdown.open-mobile').forEach(item => {
        item.classList.remove('open-mobile');
        const btn = item.querySelector('.dropdown-toggle-btn');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    });
}

document.addEventListener('DOMContentLoaded', function () {
    // -------------------------------------------------------------
    // 1. Mobile Navigation & Dropdowns
    // -------------------------------------------------------------
    const menuToggle = document.querySelector('.menu-toggle') || document.getElementById('menuToggle');
    if (menuToggle) {
        menuToggle.removeAttribute('onclick'); // prevent any double-firing with inline onclick
        menuToggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            toggleMenu(e);
        });
    }

    const navBackdrop = document.getElementById('navBackdrop');
    if (navBackdrop) {
        navBackdrop.addEventListener('click', function () {
            closeMenu();
        });
    }

    // Mobile Dropdown accordion toggles - opens manually when clicked
    const dropdownItems = document.querySelectorAll('.nav-item.has-dropdown');
    dropdownItems.forEach(item => {
        const toggleBtn = item.querySelector('.dropdown-toggle-btn');
        const mainLink = item.querySelector('.nav-link');

        function toggleDropdown(e) {
            if (window.innerWidth <= 991) {
                if (e) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                const isOpen = item.classList.contains('open-mobile');

                // Close other open submenus for clean accordion display
                dropdownItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('open-mobile');
                        const otherBtn = otherItem.querySelector('.dropdown-toggle-btn');
                        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                    }
                });

                item.classList.toggle('open-mobile', !isOpen);
                if (toggleBtn) {
                    toggleBtn.setAttribute('aria-expanded', String(!isOpen));
                }
            }
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', toggleDropdown);
        }

        if (mainLink) {
            mainLink.addEventListener('click', toggleDropdown);
        }
    });

    // Nested Dropdown Submenu Toggle (Our Expertise -> Product Safety, etc.)
    const nestedSubmenuItems = document.querySelectorAll('.dropdown-submenu-item.has-nested');
    nestedSubmenuItems.forEach(nestedItem => {
        const toggleLink = nestedItem.querySelector('.dropdown-submenu-toggle');
        if (toggleLink) {
            toggleLink.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const isOpen = nestedItem.classList.toggle('open-nested');
                toggleLink.setAttribute('aria-expanded', String(isOpen));
            });
        }
    });

    // Close nested menus on clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.dropdown-submenu-item.has-nested')) {
            nestedSubmenuItems.forEach(item => {
                item.classList.remove('open-nested');
                const toggle = item.querySelector('.dropdown-submenu-toggle');
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            });
        }
    });

    // Close menu when clicking sub-menu destination links or direct nav links
    const destinationLinks = document.querySelectorAll('.dropdown-menu a:not(.dropdown-submenu-toggle), .nav-item:not(.has-dropdown) .nav-link, .mobile-nav-action');
    destinationLinks.forEach(link => {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 991) {
                closeMenu();
            }
        });
    });

    // Close menu on Escape key press
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeMenu();
        }
    });

    // Close menu when resized to desktop breakpoint (>991px)
    window.addEventListener('resize', function () {
        if (window.innerWidth > 991) {
            closeMenu();
        }
    });

    // -------------------------------------------------------------
    // 2. Hero Carousel Slider
    // -------------------------------------------------------------
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    const carouselContainer = document.querySelector('.homepage_mycarousel');

    if (slides.length > 0) {
        let currentSlide = 0;
        let slideInterval = null;
        const slideDelay = 6000;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
            currentSlide = index;
        }

        function nextSlide() {
            let nextIndex = (currentSlide + 1) % slides.length;
            showSlide(nextIndex);
        }

        function prevSlide() {
            let prevIndex = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(prevIndex);
        }

        function startAutoPlay() {
            if (!slideInterval) {
                slideInterval = setInterval(nextSlide, slideDelay);
            }
        }

        function stopAutoPlay() {
            if (slideInterval) {
                clearInterval(slideInterval);
                slideInterval = null;
            }
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                nextSlide();
                stopAutoPlay();
                startAutoPlay();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prevSlide();
                stopAutoPlay();
                startAutoPlay();
            });
        }

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', function () {
                showSlide(idx);
                stopAutoPlay();
                startAutoPlay();
            });
        });

        if (carouselContainer) {
            carouselContainer.addEventListener('mouseenter', stopAutoPlay);
            carouselContainer.addEventListener('mouseleave', startAutoPlay);
        }

        startAutoPlay();
    }

    // -------------------------------------------------------------
    // 3. Back to Top Button
    // -------------------------------------------------------------
    const backToTopBtn = document.getElementById('backToTop');

    if (backToTopBtn) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });

        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // -------------------------------------------------------------
    // 4. Form Validation & Auto-dismiss alerts
    // -------------------------------------------------------------
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.6s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 600);
        }, 5000);
    });
});
