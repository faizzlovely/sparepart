/* ============================================================
   ARTgarage - Main JavaScript
   ============================================================ */

'use strict';

const BASE_URL = document.getElementById('base_url')?.value || '';

// ============================================================
// LOADING SCREEN
// ============================================================
window.addEventListener('load', () => {
    const loader = document.getElementById('loading-screen');
    if (loader) {
        setTimeout(() => {
            loader.classList.add('hidden');
            setTimeout(() => loader.remove(), 600);
        }, 1800);
    }
});

// ============================================================
// AOS INIT
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 700,
            once: true,
            offset: 60,
            easing: 'ease-out-cubic'
        });
    }

    initNavbar();
    initParticles();
    initBackToTop();
    initSearch();
    initCounters();
    initDarkMode();
    initPromoTicker();
    initSmoothScroll();
    initStaggerChildren();
});

// ============================================================
// NAVBAR
// ============================================================
function initNavbar() {
    const navbar = document.getElementById('mainNavbar');
    if (!navbar) return;

    const onScroll = () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

// ============================================================
// PARTICLES
// ============================================================
function initParticles() {
    const container = document.getElementById('particles-bg');
    if (!container) return;

    const colors = ['#F97316', '#EF4444', '#F97316', '#FBBF24'];
    const count = window.innerWidth < 768 ? 15 : 30;

    for (let i = 0; i < count; i++) {
        createParticle(container, colors);
    }
}

function createParticle(container, colors) {
    const p = document.createElement('div');
    p.className = 'particle';

    const size = Math.random() * 4 + 1;
    const color = colors[Math.floor(Math.random() * colors.length)];
    const left = Math.random() * 100;
    const duration = Math.random() * 20 + 15;
    const delay = Math.random() * 15;

    p.style.cssText = `
        width: ${size}px;
        height: ${size}px;
        background: ${color};
        left: ${left}%;
        bottom: -10px;
        animation-duration: ${duration}s;
        animation-delay: -${delay}s;
        opacity: ${Math.random() * 0.5 + 0.1};
    `;

    container.appendChild(p);
}

// ============================================================
// BACK TO TOP
// ============================================================
function initBackToTop() {
    const btn = document.getElementById('backToTop');
    if (!btn) return;

    window.addEventListener('scroll', () => {
        btn.classList.toggle('show', window.scrollY > 400);
    }, { passive: true });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// ============================================================
// REAL-TIME SEARCH
// ============================================================
function initSearch() {
    setupSearch('navSearchInput', 'searchResults');
    setupSearch('mobileSearchInput', 'mobileSearchResults');
}

function setupSearch(inputId, dropdownId) {
    const input = document.getElementById(inputId);
    const dropdown = document.getElementById(dropdownId);
    if (!input || !dropdown) return;

    let searchTimeout;

    input.addEventListener('input', () => {
        const query = input.value.trim();
        clearTimeout(searchTimeout);

        if (query.length < 2) {
            dropdown.classList.remove('show');
            dropdown.innerHTML = '';
            return;
        }

        searchTimeout = setTimeout(() => {
            performSearch(query, dropdown);
        }, 300);
    });

    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2) {
            dropdown.classList.add('show');
        }
    });

    document.addEventListener('click', (e) => {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });
}

function performSearch(query, dropdown) {
    const csrfToken = document.getElementById('csrf_token')?.value || '';

    dropdown.innerHTML = '<div class="search-item"><div class="skeleton" style="width:40px;height:40px;border-radius:8px"></div><div style="flex:1"><div class="skeleton skeleton-text w-75"></div><div class="skeleton skeleton-text w-50" style="height:10px"></div></div></div>';
    dropdown.classList.add('show');

    fetch(`${BASE_URL}/ajax/search.php`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `query=${encodeURIComponent(query)}&csrf_token=${encodeURIComponent(csrfToken)}`
    })
    .then(r => r.json())
    .then(data => {
        if (!data.results || data.results.length === 0) {
            dropdown.innerHTML = `<div class="search-item text-muted"><i class="fas fa-search-minus me-2"></i>Produk "${query}" tidak ditemukan</div>`;
            return;
        }

        dropdown.innerHTML = data.results.map(p => `
            <a href="${BASE_URL}/product-detail.php?id=${p.id}" class="search-item">
                <img src="${p.image_url}" alt="${escapeHtml(p.name)}" onerror="this.src='${BASE_URL}/assets/images/no-product.png'">
                <div>
                    <div class="fw-semibold">${escapeHtml(p.name)}</div>
                    <div class="text-orange" style="font-size:0.75rem;font-family:'Orbitron',sans-serif">${formatRupiah(p.price)}</div>
                </div>
            </a>
        `).join('');

        if (data.total > 5) {
            dropdown.innerHTML += `<a href="${BASE_URL}/products.php?q=${encodeURIComponent(query)}" class="search-item fw-semibold text-orange">
                <i class="fas fa-arrow-right me-2"></i>Lihat semua ${data.total} hasil
            </a>`;
        }
    })
    .catch(() => {
        dropdown.innerHTML = '<div class="search-item text-muted"><i class="fas fa-exclamation-circle me-2"></i>Gagal memuat hasil</div>';
    });
}

// ============================================================
// ANIMATED COUNTERS
// ============================================================
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (counters.length === 0) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));
}

function animateCounter(el) {
    const target = parseInt(el.getAttribute('data-counter')) || 0;
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 2000;
    const start = Date.now();

    const tick = () => {
        const elapsed = Date.now() - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = Math.round(eased * target);
        el.textContent = current.toLocaleString('id-ID') + suffix;
        if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
}

// ============================================================
// DARK MODE
// ============================================================
function initDarkMode() {
    const toggle = document.getElementById('darkModeToggle');
    const icon = document.getElementById('darkModeIcon');
    if (!toggle) return;

    const savedMode = localStorage.getItem('artgarage-dark') ?? 'dark';

    const applyMode = (mode) => {
        if (mode === 'light') {
            document.body.classList.add('light-mode');
            if (icon) { icon.className = 'fas fa-sun'; }
        } else {
            document.body.classList.remove('light-mode');
            if (icon) { icon.className = 'fas fa-moon'; }
        }
        localStorage.setItem('artgarage-dark', mode);
    };

    applyMode(savedMode);

    toggle.addEventListener('click', () => {
        const current = localStorage.getItem('artgarage-dark') ?? 'dark';
        applyMode(current === 'dark' ? 'light' : 'dark');
    });
}

// ============================================================
// PROMO TICKER (duplicate for seamless loop)
// ============================================================
function initPromoTicker() {
    const ticker = document.querySelector('.promo-ticker');
    if (!ticker) return;
    const clone = ticker.innerHTML;
    ticker.innerHTML += clone;
}

// ============================================================
// SMOOTH SCROLL
// ============================================================
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
}

// ============================================================
// STAGGER CHILDREN
// ============================================================
function initStaggerChildren() {
    const staggerEls = document.querySelectorAll('.stagger-children');
    const obs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('animated');
                obs.unobserve(e.target);
            }
        });
    }, { threshold: 0.2 });
    staggerEls.forEach(el => obs.observe(el));
}

// ============================================================
// UTILITIES
// ============================================================
function escapeHtml(str) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(str).replace(/[&<>"']/g, m => map[m]);
}

function formatRupiah(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

function updateCartBadge(count) {
    let badge = document.getElementById('cartBadge');
    if (count > 0) {
        if (!badge) {
            const cartBtn = document.querySelector('a[href*="cart.php"]');
            if (cartBtn) {
                badge = document.createElement('span');
                badge.id = 'cartBadge';
                badge.className = 'badge-cart';
                cartBtn.style.position = 'relative';
                cartBtn.appendChild(badge);
            }
        }
        if (badge) badge.textContent = count;
    } else if (badge) {
        badge.remove();
    }
}

// Expose globals
window.updateCartBadge = updateCartBadge;
window.formatRupiah = formatRupiah;
window.escapeHtml = escapeHtml;
