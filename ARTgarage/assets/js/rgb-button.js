/* ============================================================
   ARTgarage - RGB Button & Neon Effects
   ============================================================ */

'use strict';

document.addEventListener('DOMContentLoaded', () => {
    initRGBButtons();
    initNeonHover();
    initRippleEffect();
    initGlowCards();
});

// ============================================================
// RGB BUTTON EFFECT
// ============================================================
function initRGBButtons() {
    const rgbButtons = document.querySelectorAll('.rgb-btn');

    rgbButtons.forEach(btn => {
        btn.addEventListener('mouseenter', () => {
            btn.style.animation = 'rgbPulse 1.5s ease infinite';
        });

        btn.addEventListener('mouseleave', () => {
            btn.style.animation = '';
        });

        btn.addEventListener('click', (e) => {
            createClickWave(btn, e);
        });
    });
}

function createClickWave(btn, e) {
    const rect = btn.getBoundingClientRect();
    const wave = document.createElement('span');
    const size = Math.max(rect.width, rect.height);
    const x = e.clientX - rect.left - size / 2;
    const y = e.clientY - rect.top - size / 2;

    wave.style.cssText = `
        position: absolute;
        width: ${size}px;
        height: ${size}px;
        left: ${x}px;
        top: ${y}px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        transform: scale(0);
        animation: waveEffect 0.6s linear;
        pointer-events: none;
        z-index: 9999;
    `;

    const prevPosition = btn.style.position;
    if (!prevPosition || prevPosition === 'static') {
        btn.style.position = 'relative';
    }
    btn.style.overflow = 'hidden';
    btn.appendChild(wave);

    setTimeout(() => wave.remove(), 600);
}

// ============================================================
// NEON HOVER EFFECT
// ============================================================
function initNeonHover() {
    const neonEls = document.querySelectorAll('.neon-hover');

    neonEls.forEach(el => {
        el.addEventListener('mouseenter', () => {
            el.style.textShadow = '0 0 10px #F97316, 0 0 20px #F97316, 0 0 40px #F97316';
            el.style.transition = 'text-shadow 0.3s ease';
        });

        el.addEventListener('mouseleave', () => {
            el.style.textShadow = '';
        });
    });
}

// ============================================================
// RIPPLE EFFECT (all .btn-orange, .btn-auth)
// ============================================================
function initRippleEffect() {
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-orange, .btn-auth, .btn-hero-primary, .btn-add-cart');
        if (!btn) return;
        createClickWave(btn, e);
    });
}

// ============================================================
// GLOW CARD MOUSE TRACKING
// ============================================================
function initGlowCards() {
    const cards = document.querySelectorAll('.product-card, .glass-card, .stat-card-admin');

    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const percentX = (x / rect.width) * 100;
            const percentY = (y / rect.height) * 100;

            card.style.background = `radial-gradient(circle at ${percentX}% ${percentY}%, rgba(249,115,22,0.06) 0%, transparent 60%), var(--dark-card, #1E293B)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.background = '';
        });
    });
}

// Add CSS for wave and RGB pulse
const rgbStyle = document.createElement('style');
rgbStyle.textContent = `
    @keyframes waveEffect {
        to { transform: scale(4); opacity: 0; }
    }
    @keyframes rgbPulse {
        0%   { box-shadow: 0 0 10px #ff000066, 0 0 20px #ff000033; }
        16%  { box-shadow: 0 0 10px #ff770066, 0 0 20px #ff770033; }
        33%  { box-shadow: 0 0 10px #ffff0066, 0 0 20px #ffff0033; }
        50%  { box-shadow: 0 0 10px #00ff0066, 0 0 20px #00ff0033; }
        66%  { box-shadow: 0 0 10px #0000ff66, 0 0 20px #0000ff33; }
        83%  { box-shadow: 0 0 10px #8b00ff66, 0 0 20px #8b00ff33; }
        100% { box-shadow: 0 0 10px #ff000066, 0 0 20px #ff000033; }
    }
    .btn-orange, .btn-hero-primary, .btn-add-cart, .btn-auth {
        position: relative;
        overflow: hidden;
    }
`;
document.head.appendChild(rgbStyle);
