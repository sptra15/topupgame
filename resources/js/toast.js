/*
|--------------------------------------------------------------------------
| GLOBAL TOAST NOTIFICATION
|--------------------------------------------------------------------------
|
| Cara penggunaan:
|
| showToast('success', 'Data berhasil disimpan.');
| showToast('error', 'Data gagal disimpan.');
| showToast('warning', 'Periksa kembali data kamu.');
| showToast('info', 'Pembayaran sedang diproses.');
|
*/

const toastConfig = {
    success: {
        title: 'Berhasil',
        icon: '✅',
        wrapperClass: 'bg-green-500 text-white',
        progressClass: 'bg-white/70',
    },

    error: {
        title: 'Gagal',
        icon: '❌',
        wrapperClass: 'bg-red-500 text-white',
        progressClass: 'bg-white/70',
    },

    warning: {
        title: 'Peringatan',
        icon: '⚠️',
        wrapperClass: 'bg-yellow-500 text-black',
        progressClass: 'bg-black/40',
    },

    info: {
        title: 'Informasi',
        icon: 'ℹ️',
        wrapperClass: 'bg-cyan-500 text-white',
        progressClass: 'bg-white/70',
    },
};

/**
 * Escape text agar pesan yang ditampilkan aman.
 *
 * @param {string} value
 * @returns {string}
 */
function escapeHtml(value) {
    const element = document.createElement('div');

    element.textContent = String(value);

    return element.innerHTML;
}

/**
 * Menghapus toast dengan animasi.
 *
 * @param {HTMLElement} toast
 */
function removeToast(toast) {
    if (!toast || toast.dataset.removing === 'true') {
        return;
    }

    toast.dataset.removing = 'true';

    toast.classList.remove('toast-enter');
    toast.classList.add('toast-exit');

    setTimeout(() => {
        toast.remove();
    }, 250);
}

/**
 * Menampilkan toast notification.
 *
 * @param {'success'|'error'|'warning'|'info'} type
 * @param {string} message
 * @param {number} duration
 */
function showToast(type = 'success', message = 'Aksi berhasil dijalankan.', duration = 4000) {
    const container = document.getElementById('toastContainer');

    if (!container) {
        console.warn('Toast container tidak ditemukan.');

        return;
    }

    const selectedConfig = toastConfig[type] ?? toastConfig.success;

    const toast = document.createElement('div');

    toast.className = `
        toast-enter
        pointer-events-auto
        relative
        overflow-hidden
        rounded-3xl
        border
        border-white/10
        ${selectedConfig.wrapperClass}
        shadow-2xl
    `;

    toast.innerHTML = `
        <div class="flex items-start gap-4 p-4 sm:p-5">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/20 text-xl sm:h-12 sm:w-12 sm:text-2xl">
                ${selectedConfig.icon}
            </div>

            <div class="min-w-0 flex-1">

                <h3 class="mb-1 text-base font-black sm:text-lg">
                    ${selectedConfig.title}
                </h3>

                <p class="wrap-break-word text-sm leading-relaxed opacity-90">
                    ${escapeHtml(message)}
                </p>

            </div>

            <button
                type="button"
                aria-label="Tutup notifikasi"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 transition hover:bg-white/20">

                ✕

            </button>

        </div>

        <div class="h-1 w-full bg-black/10">

            <div
                class="toast-progress h-full ${selectedConfig.progressClass}"
                style="animation-duration: ${duration}ms;">
            </div>

        </div>
    `;

    const closeButton = toast.querySelector('button');

    closeButton.addEventListener('click', () => {
        removeToast(toast);
    });

    container.appendChild(toast);

    setTimeout(() => {
        removeToast(toast);
    }, duration);
}

/*
|--------------------------------------------------------------------------
| GLOBAL ACCESS
|--------------------------------------------------------------------------
|
| Agar function dapat dipanggil langsung dari onclick di file Blade:
|
| onclick="showToast('success', 'Data berhasil disimpan.')"
|
*/

window.showToast = showToast;
window.removeToast = removeToast;
