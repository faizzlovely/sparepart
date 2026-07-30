/* ============================================================
   ARTgarage - SweetAlert2 Helper
   ============================================================ */

'use strict';

const ArtAlert = {
    _defaults: {
        confirmButtonColor: '#F97316',
        cancelButtonColor: '#6B7280',
        background: '#1E293B',
        color: '#FFFFFF',
        customClass: {
            popup: 'art-swal-popup',
            title: 'art-swal-title',
            confirmButton: 'art-swal-confirm',
            cancelButton: 'art-swal-cancel',
        }
    },

    success(title, text = '', timer = 3000) {
        return Swal.fire({
            ...this._defaults,
            icon: 'success',
            title,
            text,
            timer,
            timerProgressBar: true,
            showConfirmButton: timer === 0,
            showClass: { popup: 'animate__animated animate__bounceIn' },
            hideClass: { popup: 'animate__animated animate__zoomOut' }
        });
    },

    error(title, text = '') {
        return Swal.fire({
            ...this._defaults,
            icon: 'error',
            title,
            text,
            showClass: { popup: 'animate__animated animate__shakeX' }
        });
    },

    warning(title, text = '') {
        return Swal.fire({
            ...this._defaults,
            icon: 'warning',
            title,
            text,
        });
    },

    info(title, text = '') {
        return Swal.fire({
            ...this._defaults,
            icon: 'info',
            title,
            text,
            timer: 3000,
            timerProgressBar: true
        });
    },

    confirm(title, text = '', confirmText = 'Ya, Lanjutkan', cancelText = 'Batal') {
        return Swal.fire({
            ...this._defaults,
            icon: 'question',
            title,
            text,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: cancelText,
            reverseButtons: true,
        });
    },

    orderSuccess(orderNumber) {
        return Swal.fire({
            ...this._defaults,
            icon: 'success',
            title: '<span style="color:#F97316;font-family:Orbitron,sans-serif">Pesanan Berhasil!</span>',
            html: `
                <div style="text-align:center;padding:1rem 0">
                    <div style="background:rgba(249,115,22,0.1);border:1px solid rgba(249,115,22,0.3);border-radius:12px;padding:1rem;margin-bottom:1rem">
                        <div style="font-size:0.75rem;color:#94A3B8;text-transform:uppercase;letter-spacing:2px;margin-bottom:0.25rem">Nomor Pesanan</div>
                        <div style="font-family:Orbitron,sans-serif;font-size:1.2rem;font-weight:900;color:#F97316">${orderNumber}</div>
                    </div>
                    <div style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.3);border-radius:12px;padding:0.75rem;margin-bottom:1rem">
                        <div style="font-size:0.8rem;color:#10B981;font-weight:600">
                            <i class="fas fa-clock me-1"></i>Status: Menunggu Konfirmasi Admin
                        </div>
                    </div>
                    <p style="color:#CBD5E1;font-size:0.9rem">
                        Terima kasih telah berbelanja di <strong style="color:#F97316">ARTgarage</strong>.<br>
                        Pesanan Anda sedang diproses. Kami akan segera menghubungi Anda.
                    </p>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-history me-1"></i>Lihat Pesanan',
            cancelButtonText: '<i class="fas fa-shopping-bag me-1"></i>Lanjut Belanja',
        });
    },

    deleteConfirm(itemName = 'item ini') {
        return Swal.fire({
            ...this._defaults,
            icon: 'warning',
            title: 'Hapus Item',
            html: `<p style="color:#CBD5E1">Apakah Anda yakin ingin menghapus <strong style="color:#EF4444">${itemName}</strong>? Tindakan ini tidak dapat dibatalkan.</p>`,
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-trash me-1"></i>Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#EF4444',
        });
    },

    loading(title = 'Memproses...') {
        return Swal.fire({
            ...this._defaults,
            title,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });
    },

    toast(type, title, position = 'top-end') {
        const icons = { success: '✅', error: '❌', warning: '⚠️', info: 'ℹ️' };
        return Swal.mixin({
            toast: true,
            position,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#1E293B',
            color: '#FFFFFF',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        }).fire({ icon: type, title });
    },

    cartAdded(productName) {
        return this.toast('success', `${productName} ditambahkan ke keranjang! 🛒`);
    },

    wishlistAdded(productName) {
        return this.toast('success', `${productName} ditambahkan ke wishlist! ❤️`);
    },

    wishlistRemoved(productName) {
        return this.toast('info', `${productName} dihapus dari wishlist.`);
    }
};

// SweetAlert2 Popup CSS
const swalStyle = document.createElement('style');
swalStyle.textContent = `
    .art-swal-popup {
        border: 1px solid rgba(249,115,22,0.3) !important;
        border-radius: 20px !important;
        box-shadow: 0 25px 60px rgba(0,0,0,0.5), 0 0 30px rgba(249,115,22,0.1) !important;
    }
    .art-swal-title {
        font-family: 'Orbitron', sans-serif !important;
        font-size: 1.2rem !important;
    }
    .art-swal-confirm {
        border-radius: 10px !important;
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 600 !important;
        padding: 0.6rem 1.5rem !important;
    }
    .art-swal-cancel {
        border-radius: 10px !important;
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 600 !important;
        padding: 0.6rem 1.5rem !important;
    }
    .swal2-timer-progress-bar {
        background: linear-gradient(90deg, #F97316, #EF4444) !important;
    }
`;
document.head.appendChild(swalStyle);

window.ArtAlert = ArtAlert;
