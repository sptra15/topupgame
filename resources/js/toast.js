/*
|--------------------------------------------------------------------------
| GLOBAL TOAST NOTIFICATION
|--------------------------------------------------------------------------
|
| Contoh:
| showToast('success', 'Data berhasil disimpan.');
| showToast('error', 'Terjadi kesalahan.');
| showToast('warning', 'Periksa kembali data Anda.');
| showToast('info', 'Informasi tambahan.');
|
*/

window.showToast = function (
    type = 'info',
    message = '',
    duration = 3500
) {
    const toastContainer = getToastContainer();

    const config = getToastConfig(type);

    const toast = document.createElement('div');

    toast.className = [
        'toast-enter',
        'pointer-events-auto',
        'relative',
        'w-full',
        'overflow-hidden',
        'rounded-2xl',
        'border',
        'bg-slate-900/95',
        'p-4',
        'shadow-2xl',
        'backdrop-blur-xl',
        config.borderClass,
    ].join(' ');

    toast.innerHTML = `
        <div class="flex items-start gap-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl ${config.iconBackgroundClass}">
                ${config.icon}
            </div>

            <div class="min-w-0 flex-1">

                <p class="text-sm font-black ${config.titleClass}">
                    ${escapeHtml(config.title)}
                </p>

                <p class="mt-1 text-xs leading-relaxed text-gray-300">
                    ${escapeHtml(message)}
                </p>

            </div>

            <button
                type="button"
                aria-label="Tutup notifikasi"
                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-sm text-gray-500 transition hover:bg-white/10 hover:text-white">

                ✕

            </button>

        </div>

        <div class="absolute inset-x-0 bottom-0 h-1 bg-white/5">

            <div
                class="toast-progress h-full ${config.progressClass}"
                style="animation-duration: ${duration}ms;">
            </div>

        </div>
    `;

    const closeButton = toast.querySelector('button');

    const closeToast = function () {
        if (!toast.isConnected) {
            return;
        }

        toast.classList.remove('toast-enter');
        toast.classList.add('toast-exit');

        window.setTimeout(() => {
            toast.remove();
        }, 250);
    };

    closeButton.addEventListener(
        'click',
        closeToast
    );

    toastContainer.appendChild(toast);

    window.setTimeout(
        closeToast,
        duration
    );
};

function getToastContainer() {
    let container = document.getElementById(
        'globalToastContainer'
    );

    if (container) {
        return container;
    }

    container = document.createElement('div');

    container.id = 'globalToastContainer';

    container.className = [
        'pointer-events-none',
        'fixed',
        'right-4',
        'top-4',
        'z-[9999]',
        'flex',
        'w-[calc(100%-2rem)]',
        'max-w-sm',
        'flex-col',
        'gap-3',
        'sm:right-6',
        'sm:top-6',
    ].join(' ');

    document.body.appendChild(container);

    return container;
}

function getToastConfig(type) {
    const configs = {
        success: {
            title: 'Berhasil',
            icon: '✅',
            borderClass: 'border-green-500/20',
            iconBackgroundClass: 'bg-green-500/10',
            titleClass: 'text-green-300',
            progressClass: 'bg-green-500',
        },

        error: {
            title: 'Terjadi Kesalahan',
            icon: '⚠️',
            borderClass: 'border-red-500/20',
            iconBackgroundClass: 'bg-red-500/10',
            titleClass: 'text-red-300',
            progressClass: 'bg-red-500',
        },

        warning: {
            title: 'Perhatian',
            icon: '⚠️',
            borderClass: 'border-yellow-500/20',
            iconBackgroundClass: 'bg-yellow-500/10',
            titleClass: 'text-yellow-300',
            progressClass: 'bg-yellow-500',
        },

        info: {
            title: 'Informasi',
            icon: 'ℹ️',
            borderClass: 'border-cyan-500/20',
            iconBackgroundClass: 'bg-cyan-500/10',
            titleClass: 'text-cyan-300',
            progressClass: 'bg-cyan-500',
        },
    };

    return configs[type] ?? configs.info;
}

function escapeHtml(value) {
    const element = document.createElement('div');

    element.textContent = String(value);

    return element.innerHTML;
}
