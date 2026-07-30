/* ============================================================
   ARTgarage - Cart JavaScript (AJAX)
   ============================================================ */

'use strict';

const Cart = {
    init() {
        this.bindEvents();
    },

    bindEvents() {
        // Add to cart (product cards)
        document.addEventListener('click', (e) => {
            const addBtn = e.target.closest('.btn-add-cart[data-product-id]');
            if (addBtn) {
                e.preventDefault();
                this.addToCart(addBtn);
            }

            const removeBtn = e.target.closest('.btn-remove-cart');
            if (removeBtn) {
                e.preventDefault();
                this.removeFromCart(removeBtn);
            }

            const wishBtn = e.target.closest('.btn-wishlist[data-product-id]');
            if (wishBtn) {
                e.preventDefault();
                this.toggleWishlist(wishBtn);
            }
        });

        // Quantity buttons
        document.addEventListener('click', (e) => {
            const plusBtn = e.target.closest('.qty-btn.plus');
            const minusBtn = e.target.closest('.qty-btn.minus');

            if (plusBtn) this.updateQty(plusBtn, 1);
            if (minusBtn) this.updateQty(minusBtn, -1);
        });

        // Qty input change
        document.addEventListener('change', (e) => {
            const qtyInput = e.target.closest('.qty-input[data-cart-id]');
            if (qtyInput) this.setQty(qtyInput);
        });
    },

    async addToCart(btn) {
        const productId = btn.dataset.productId;
        const qty = btn.dataset.qty || 1;
        const csrfToken = document.getElementById('csrf_token')?.value || '';
        const productName = btn.dataset.productName || 'Produk';

        // Check login
        if (btn.dataset.requireLogin === 'true') {
            ArtAlert.warning('Login Diperlukan', 'Silakan login terlebih dahulu untuk menambahkan ke keranjang.')
                .then(result => {
                    if (result.isConfirmed) {
                        window.location.href = `${window.BASE_URL || ''}/auth/login.php`;
                    }
                });
            return;
        }

        const originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;

        try {
            const res = await fetch(`${window.BASE_URL || ''}/ajax/cart.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=add&product_id=${productId}&quantity=${qty}&csrf_token=${encodeURIComponent(csrfToken)}`
            });
            const data = await res.json();

            if (data.success) {
                if (window.updateCartBadge) updateCartBadge(data.cart_count);
                if (window.ArtAlert) ArtAlert.cartAdded(productName);

                btn.innerHTML = '<i class="fas fa-check"></i> Ditambahkan';
                btn.style.background = 'linear-gradient(135deg, #10B981, #059669)';
                setTimeout(() => {
                    btn.innerHTML = originalContent;
                    btn.style.background = '';
                    btn.disabled = false;
                }, 2000);
            } else {
                btn.innerHTML = originalContent;
                btn.disabled = false;
                if (window.ArtAlert) ArtAlert.error('Gagal', data.message || 'Gagal menambahkan ke keranjang.');
            }
        } catch {
            btn.innerHTML = originalContent;
            btn.disabled = false;
            if (window.ArtAlert) ArtAlert.error('Error', 'Terjadi kesalahan. Coba lagi.');
        }
    },

    async removeFromCart(btn) {
        const cartId = btn.dataset.cartId;
        const csrfToken = document.getElementById('csrf_token')?.value || '';

        const confirm = await ArtAlert.confirm('Hapus Item', 'Hapus item ini dari keranjang?', 'Ya, Hapus', 'Batal');
        if (!confirm.isConfirmed) return;

        try {
            const res = await fetch(`${window.BASE_URL || ''}/ajax/cart.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=remove&cart_id=${cartId}&csrf_token=${encodeURIComponent(csrfToken)}`
            });
            const data = await res.json();

            if (data.success) {
                const item = btn.closest('.cart-item, [data-cart-row]');
                if (item) {
                    item.style.animation = 'fadeOut 0.3s ease';
                    setTimeout(() => item.remove(), 300);
                }
                updateCartBadge(data.cart_count);
                updateCartTotal(data.total);
                ArtAlert.toast('success', 'Item dihapus dari keranjang');

                if (data.cart_count === 0) {
                    setTimeout(() => location.reload(), 500);
                }
            } else {
                ArtAlert.error('Gagal', data.message || 'Gagal menghapus item.');
            }
        } catch {
            ArtAlert.error('Error', 'Terjadi kesalahan.');
        }
    },

    async updateQty(btn, delta) {
        const qtyInput = btn.closest('.qty-control')?.querySelector('.qty-input');
        if (!qtyInput) return;

        const cartId = qtyInput.dataset.cartId;
        let qty = parseInt(qtyInput.value) + delta;
        const min = parseInt(qtyInput.min) || 1;
        const max = parseInt(qtyInput.max) || 99;
        qty = Math.max(min, Math.min(max, qty));

        qtyInput.value = qty;
        await this.syncQty(cartId, qty, qtyInput);
    },

    async setQty(input) {
        const cartId = input.dataset.cartId;
        let qty = parseInt(input.value) || 1;
        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 99;
        qty = Math.max(min, Math.min(max, qty));
        input.value = qty;
        await this.syncQty(cartId, qty, input);
    },

    async syncQty(cartId, qty, input) {
        const csrfToken = document.getElementById('csrf_token')?.value || '';

        try {
            const res = await fetch(`${window.BASE_URL || ''}/ajax/cart.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=update&cart_id=${cartId}&quantity=${qty}&csrf_token=${encodeURIComponent(csrfToken)}`
            });
            const data = await res.json();

            if (data.success) {
                updateCartBadge(data.cart_count);
                updateCartTotal(data.total);

                // Update item subtotal display
                const row = input.closest('[data-cart-row]');
                if (row) {
                    const subtotalEl = row.querySelector('.item-subtotal');
                    if (subtotalEl && data.item_subtotal) {
                        subtotalEl.textContent = formatRupiah(data.item_subtotal);
                    }
                }
            } else {
                ArtAlert.toast('error', data.message || 'Gagal update jumlah');
            }
        } catch {
            ArtAlert.toast('error', 'Terjadi kesalahan');
        }
    },

    async toggleWishlist(btn) {
        const productId = btn.dataset.productId;
        const csrfToken = document.getElementById('csrf_token')?.value || '';
        const productName = btn.dataset.productName || 'Produk';
        const isActive = btn.classList.contains('active');

        try {
            const res = await fetch(`${window.BASE_URL || ''}/ajax/wishlist.php`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=${isActive ? 'remove' : 'add'}&product_id=${productId}&csrf_token=${encodeURIComponent(csrfToken)}`
            });
            const data = await res.json();

            if (data.success) {
                btn.classList.toggle('active', !isActive);
                if (!isActive) {
                    ArtAlert.wishlistAdded(productName);
                } else {
                    ArtAlert.wishlistRemoved(productName);
                }
            } else if (data.require_login) {
                ArtAlert.warning('Login Diperlukan', 'Silakan login untuk menambahkan ke wishlist.');
            } else {
                ArtAlert.error('Gagal', data.message);
            }
        } catch {
            ArtAlert.error('Error', 'Terjadi kesalahan.');
        }
    }
};

function updateCartTotal(total) {
    const totalEl = document.getElementById('cartTotal');
    if (totalEl && total !== undefined) {
        totalEl.textContent = formatRupiah(total);
    }
    const summaryTotal = document.getElementById('summaryTotal');
    if (summaryTotal && total !== undefined) {
        summaryTotal.textContent = formatRupiah(total);
    }
}

function formatRupiah(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

// Fade out animation
const cartStyle = document.createElement('style');
cartStyle.textContent = `@keyframes fadeOut { to { opacity: 0; transform: translateX(20px); } }`;
document.head.appendChild(cartStyle);

document.addEventListener('DOMContentLoaded', () => Cart.init());
window.Cart = Cart;
