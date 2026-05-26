<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Admin Panel' }}</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-slate-950 text-white">

    <div class="flex min-h-screen">

        @include('components.sidebar.admin-sidebar')

        <div class="flex-1 flex flex-col">

            @include('components.navbar.admin-navbar')

            <main class="flex-1 p-6">

                @yield('content')

            </main>

        </div>

    </div>

    <script>

        function openModal(id)
        {
            document
                .getElementById(id)
                .classList
                .remove('hidden');

            document
                .getElementById(id)
                .classList
                .add('flex');
        }

        function closeModal()
        {
            document
                .querySelectorAll('[id$="Modal"]')
                .forEach((modal) =>
                {
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                });
        }

    </script>

    <script>

        function switchTab(tabId)
        {
            // Hide all contents
            document
                .querySelectorAll('.tab-content')
                .forEach((content) =>
                {
                    content.classList.add('hidden');
                });

            // Reset all buttons
            document
                .querySelectorAll('.tab-button')
                .forEach((button) =>
                {
                    button.classList.remove('bg-violet-600','text-white');
                    button.classList.add('text-gray-400');
                });

            // Show active content
            document
                .getElementById(tabId)
                .classList
                .remove('hidden');

            // Activate button
            event.target.classList.add('bg-violet-600','text-white');
            event.target.classList.remove('text-gray-400');
        }

    </script>

    <script>

        function toggleDropdown(id)
        {
            // Close all dropdowns
            document
                .querySelectorAll('[id$="Dropdown"]')
                .forEach((dropdown) =>
                {
                    if(dropdown.id !== id)
                    {
                        dropdown.classList.add('hidden');
                    }
                });

            // Toggle selected dropdown
            document
                .getElementById(id)
                .classList
                .toggle('hidden');
        }

        // Close dropdown on click outside
        document.addEventListener('click', function(e)
        {
            if(!e.target.closest('.dropdown-trigger'))
            {
                document
                    .querySelectorAll('[id$="Dropdown"]')
                    .forEach((dropdown) =>
                    {
                        dropdown.classList.add('hidden');
                    });
            }
        });

    </script>

    <script>

        function showToast(type, message)
        {
            const container = document.getElementById('toastContainer');

            let bgColor = 'bg-green-500';
            let icon = '✅';
            let title = 'Success';

            if(type === 'error')
            {
                bgColor = 'bg-red-500';
                icon = '❌';
                title = 'Error';
            }

            if(type === 'warning')
            {
                bgColor = 'bg-yellow-500 text-black';
                icon = '⚠️';
                title = 'Warning';
            }

            const toast = document.createElement('div');

            toast.className =
                `toast-item flex items-start gap-4 p-5 rounded-[30px]
                ${bgColor}
                shadow-2xl animate-toast`;

            toast.innerHTML = `
                <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center text-2xl shrink-0">
                    ${icon}
                </div>

                <div class="flex-1">
                    <h3 class="font-black text-lg mb-1">
                        ${title}
                    </h3>

                    <p class="text-sm opacity-90">
                        ${message}
                    </p>
                </div>
            `;

            container.appendChild(toast);

            setTimeout(() =>
            {
                toast.remove();
            }, 4000);
        }

    </script>

</body>
</html>