import 'flowbite';

import './toast';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

/*
|--------------------------------------------------------------------------
| ALPINE JS
|--------------------------------------------------------------------------
|
| Collapse plugin digunakan untuk accordion sidebar:
|
| x-collapse
|
*/

Alpine.plugin(collapse);

window.Alpine = Alpine;

Alpine.start();

/*
|--------------------------------------------------------------------------
| GLOBAL MODAL
|--------------------------------------------------------------------------
|
| Function global reusable untuk seluruh halaman:
|
| openModal('modalId');
| closeModal('modalId');
| closeModal();
|
*/

window.openModal = function (id) {
    const modal = document.getElementById(id);

    if (!modal) {
        console.warn(`Modal dengan ID "${id}" tidak ditemukan.`);

        return;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    document.body.classList.add('overflow-hidden');
};

window.closeModal = function (id = null) {
    /*
    |--------------------------------------------------------------------------
    | Tutup modal tertentu
    |--------------------------------------------------------------------------
    */

    if (id) {
        const modal = document.getElementById(id);

        if (modal) {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Tutup seluruh modal
    |--------------------------------------------------------------------------
    |
    | Digunakan ketika closeModal() dipanggil tanpa parameter.
    |
    */

    if (!id) {
        document
            .querySelectorAll('[id$="Modal"]')
            .forEach((modal) => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Aktifkan scroll halaman jika tidak ada modal atau sidebar terbuka
    |--------------------------------------------------------------------------
    */

    const openedModal =
        document.querySelector('[id$="Modal"].flex');

    const openedSidebar =
        document.querySelector('[data-mobile-sidebar-open="true"]');

    if (!openedModal && !openedSidebar) {
        document.body.classList.remove('overflow-hidden');
    }
};

/*
|--------------------------------------------------------------------------
| GLOBAL DROPDOWN
|--------------------------------------------------------------------------
|
| Digunakan untuk dropdown profile dan notification navbar.
|
| toggleDropdown('profileDropdown');
|
*/

window.closeAllDropdowns = function () {
    document
        .querySelectorAll('[id$="Dropdown"]')
        .forEach((dropdown) => {
            dropdown.classList.add('hidden');
        });
};

window.toggleDropdown = function (id) {
    const dropdown = document.getElementById(id);

    if (!dropdown) {
        console.warn(`Dropdown dengan ID "${id}" tidak ditemukan.`);

        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Tutup dropdown lain sebelum membuka dropdown terpilih
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('[id$="Dropdown"]')
        .forEach((item) => {
            if (item.id !== id) {
                item.classList.add('hidden');
            }
        });

    dropdown.classList.toggle('hidden');
};

/*
|--------------------------------------------------------------------------
| SIDEBAR MOBILE GENERIC
|--------------------------------------------------------------------------
|
| Helper reusable untuk sidebar berbasis ID.
| Tetap dipertahankan agar layout public, user dashboard, dan admin lama
| tidak rusak.
|
*/

function openSidebar(sidebarId, overlayId) {
    const sidebar = document.getElementById(sidebarId);
    const overlay = document.getElementById(overlayId);

    if (!sidebar || !overlay) {
        return;
    }

    sidebar.classList.remove('-translate-x-full');
    sidebar.classList.add('translate-x-0');

    overlay.classList.remove('hidden');

    document.body.classList.add('overflow-hidden');
}

function closeSidebar(sidebarId, overlayId) {
    const sidebar = document.getElementById(sidebarId);
    const overlay = document.getElementById(overlayId);

    if (!sidebar || !overlay) {
        return;
    }

    sidebar.classList.remove('translate-x-0');
    sidebar.classList.add('-translate-x-full');

    overlay.classList.add('hidden');

    const openedModal =
        document.querySelector('[id$="Modal"].flex');

    const openedSidebar =
        document.querySelector('[data-mobile-sidebar-open="true"]');

    if (!openedModal && !openedSidebar) {
        document.body.classList.remove('overflow-hidden');
    }
}

/*
|--------------------------------------------------------------------------
| PUBLIC MOBILE MENU
|--------------------------------------------------------------------------
*/

window.openPublicMobileMenu = function () {
    openSidebar(
        'publicMobileMenu',
        'publicMobileOverlay'
    );
};

window.closePublicMobileMenu = function () {
    closeSidebar(
        'publicMobileMenu',
        'publicMobileOverlay'
    );
};

/*
|--------------------------------------------------------------------------
| USER DASHBOARD MOBILE SIDEBAR
|--------------------------------------------------------------------------
*/

window.openDashboardMobileSidebar = function () {
    openSidebar(
        'dashboardMobileSidebar',
        'dashboardMobileSidebarOverlay'
    );
};

window.closeDashboardMobileSidebar = function () {
    closeSidebar(
        'dashboardMobileSidebar',
        'dashboardMobileSidebarOverlay'
    );
};

/*
|--------------------------------------------------------------------------
| ADMIN MOBILE SIDEBAR
|--------------------------------------------------------------------------
*/

window.openAdminMobileSidebar = function () {
    openSidebar(
        'adminMobileSidebar',
        'adminMobileSidebarOverlay'
    );
};

window.closeAdminMobileSidebar = function () {
    closeSidebar(
        'adminMobileSidebar',
        'adminMobileSidebarOverlay'
    );
};

/*
|--------------------------------------------------------------------------
| SUPER ADMIN MOBILE SIDEBAR
|--------------------------------------------------------------------------
|
| Sidebar Super Admin terbaru menggunakan Alpine.js:
|
| mobileSidebarOpen
|
| Custom event berikut menjadi jembatan agar helper global lama dan layout
| Alpine terbaru tetap dapat digunakan bersamaan.
|
*/

window.openSuperadminMobileSidebar = function () {
    /*
    |--------------------------------------------------------------------------
    | Sidebar Alpine terbaru
    |--------------------------------------------------------------------------
    */

    window.dispatchEvent(
        new CustomEvent('open-superadmin-sidebar')
    );

    /*
    |--------------------------------------------------------------------------
    | Fallback untuk sidebar berbasis ID versi lama
    |--------------------------------------------------------------------------
    */

    openSidebar(
        'superadminMobileSidebar',
        'superadminMobileSidebarOverlay'
    );
};

window.closeSuperadminMobileSidebar = function () {
    /*
    |--------------------------------------------------------------------------
    | Sidebar Alpine terbaru
    |--------------------------------------------------------------------------
    */

    window.dispatchEvent(
        new CustomEvent('close-superadmin-sidebar')
    );

    /*
    |--------------------------------------------------------------------------
    | Fallback untuk sidebar berbasis ID versi lama
    |--------------------------------------------------------------------------
    */

    closeSidebar(
        'superadminMobileSidebar',
        'superadminMobileSidebarOverlay'
    );
};

/*
|--------------------------------------------------------------------------
| CLOSE ALL MOBILE SIDEBARS
|--------------------------------------------------------------------------
*/

window.closeAllMobileSidebars = function () {
    window.closePublicMobileMenu();

    window.closeDashboardMobileSidebar();

    window.closeAdminMobileSidebar();

    window.closeSuperadminMobileSidebar();
};

/*
|--------------------------------------------------------------------------
| SECRET INPUT VISIBILITY
|--------------------------------------------------------------------------
|
| Digunakan untuk API key Digiflazz, Midtrans, SMTP password, dan secret
| input lain.
|
| Contoh:
|
| onclick="toggleSecretVisibility('api_key', this)"
|
*/

window.toggleSecretVisibility = function (inputId, button) {
    const input = document.getElementById(inputId);

    if (!input || !button) {
        return;
    }

    if (input.type === 'password') {
        input.type = 'text';

        button.textContent = '🙈';

        return;
    }

    input.type = 'password';

    button.textContent = '👁️';
};

/*
|--------------------------------------------------------------------------
| GLOBAL CLICK LISTENER
|--------------------------------------------------------------------------
*/

document.addEventListener('click', function (event) {
    /*
    |--------------------------------------------------------------------------
    | Tutup dropdown jika klik dilakukan di luar trigger dan dropdown
    |--------------------------------------------------------------------------
    */

    const clickedDropdownTrigger =
        event.target.closest('.dropdown-trigger');

    const clickedDropdownContent =
        event.target.closest('[id$="Dropdown"]');

    if (!clickedDropdownTrigger && !clickedDropdownContent) {
        window.closeAllDropdowns();
    }

    /*
    |--------------------------------------------------------------------------
    | Tutup modal jika overlay modal diklik
    |--------------------------------------------------------------------------
    |
    | Modal tidak tertutup ketika pengguna mengklik bagian isi modal.
    |
    */

    const clickedModalOverlay =
        event.target.matches('[id$="Modal"]');

    if (clickedModalOverlay) {
        window.closeModal(event.target.id);
    }
});

/*
|--------------------------------------------------------------------------
| ESCAPE KEY LISTENER
|--------------------------------------------------------------------------
|
| Tekan Escape untuk menutup dropdown, modal, dan sidebar mobile.
|
*/

document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') {
        return;
    }

    window.closeAllDropdowns();

    window.closeModal();

    window.closeAllMobileSidebars();
});

/*
|--------------------------------------------------------------------------
| CLOSE SIDEBAR AFTER MOBILE LINK CLICK
|--------------------------------------------------------------------------
*/

function initializeMobileSidebarLinks() {
    const sidebarLinkSelectors = [
        '#publicMobileMenu a',
        '#dashboardMobileSidebar a',
        '#adminMobileSidebar a',
        '#superadminMobileSidebar a',
        '[data-superadmin-mobile-sidebar] a',
    ];

    sidebarLinkSelectors.forEach((selector) => {
        document
            .querySelectorAll(selector)
            .forEach((link) => {
                link.addEventListener('click', function () {
                    window.closeAllMobileSidebars();
                });
            });
    });
}

/*
|--------------------------------------------------------------------------
| SAFE DOM READY
|--------------------------------------------------------------------------
|
| Tetap berjalan meskipun script dieksekusi setelah DOMContentLoaded.
|
*/

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initializeMobileSidebarLinks
    );
} else {
    initializeMobileSidebarLinks();
}
