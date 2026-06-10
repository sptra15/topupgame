/*
|--------------------------------------------------------------------------
| GLOBAL TOAST NOTIFICATION
|--------------------------------------------------------------------------
|
| Cara penggunaan:
|
| showToast('success', 'Data berhasil disimpan.');
| showToast('error', 'Data gagal disimpan.');
| showToast('warning', 'Periksa kembali data Anda.');
| showToast('info', 'Pembayaran sedang diproses.');
|
*/

const toastConfig = {
    success: {
        title: 'Berhasil',
        icon: '✅',
        wrapperClass:
            'border-green-500/20 bg-green-500/95 text-white',
        iconClass:
            'bg-white/15',
        progressClass:
            'bg-white/70',
    },

    error: {
        title: 'Gagal',
        icon: '❌',
        wrapperClass:
            'border-red-500/20 bg-red-500/95 text-white',
        iconClass:
            'bg-white/15',
        progressClass:
            'bg-white/70',
    },

    warning: {
        title: 'Peringatan',
        icon: '⚠️',
        wrapperClass:
            'border-yellow-500/20 bg-yellow-500/95 text-black',
        iconClass:
            'bg-black/10',
        progressClass:
            'bg-black/35',
    },

    info: {
        title: 'Informasi',
        icon: 'ℹ️',
        wrapperClass:
            'border-cyan-500/20 bg-cyan-500/95 text-white',
        iconClass:
            'bg-white/15',
        progressClass:
            'bg-white/70',
    },
};

/**
 * Escape HTML agar pesan aman dari injeksi markup.
 *
 * @param {string} value
 * @returns {string}
 */
function escapeHtml(value) {
    const element =
        document.createElement(
            'div'
        );

    element.textContent =
        String(
            value
        );

    return element.innerHTML;
}

/**
 * Menghapus toast dengan animasi.
 *
 * @param {HTMLElement|null} toast
 */
function removeToast(toast) {
    if (
        ! toast
        || toast.dataset.removing === 'true'
    ) {
        return;
    }

    toast.dataset.removing =
        'true';

    toast.classList.remove(
        'toast-enter'
    );

    toast.classList.add(
        'toast-exit'
    );

    setTimeout(
        () => {
            toast.remove();
        },
        250
    );
}

/**
 * Menampilkan toast notification.
 *
 * @param {'success'|'error'|'warning'|'info'} type
 * @param {string} message
 * @param {number} duration
 */
function showToast(
    type = 'success',
    message = 'Aksi berhasil dijalankan.',
    duration = 4000
) {
    const container =
        document.getElementById(
            'toastContainer'
        );

    if (! container) {
        console.warn(
            'Toast container tidak ditemukan.'
        );

        return;
    }

    const selectedConfig =
        toastConfig[type]
        ?? toastConfig.info;

    const toast =
        document.createElement(
            'article'
        );

    toast.className = `
        toast-enter
        pointer-events-auto
        relative
        overflow-hidden
        rounded-3xl
        border
        shadow-2xl
        backdrop-blur-xl
        ${selectedConfig.wrapperClass}
    `;

    toast.innerHTML = `
        <div class="flex items-start gap-3 p-4 sm:gap-4 sm:p-5">

            <div class="
                flex
                h-11
                w-11
                shrink-0
                items-center
                justify-center
                rounded-2xl
                text-xl
                sm:h-12
                sm:w-12
                sm:text-2xl
                ${selectedConfig.iconClass}
            ">

                ${selectedConfig.icon}

            </div>

            <div class="min-w-0 flex-1">

                <h3 class="text-sm font-black sm:text-base">

                    ${selectedConfig.title}

                </h3>

                <p class="mt-1 wrap-break-word text-xs leading-relaxed opacity-90 sm:text-sm">

                    ${escapeHtml(message)}

                </p>

            </div>

            <button
                type="button"
                aria-label="Tutup notifikasi"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-xs transition hover:bg-white/20">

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

    toast
        .querySelector(
            'button'
        )
        ?.addEventListener(
            'click',
            () => {
                removeToast(
                    toast
                );
            }
        );

    container.appendChild(
        toast
    );

    setTimeout(
        () => {
            removeToast(
                toast
            );
        },
        duration
    );
}

/*
|--------------------------------------------------------------------------
| GLOBAL ACCESS
|--------------------------------------------------------------------------
*/

window.showToast =
    showToast;

window.removeToast =
    removeToast;
