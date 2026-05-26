<x-modals.modal id="createProductModal">

    {{-- Header --}}
    <x-modals.modal-header>

        <div>

            <h2 class="text-3xl font-black mb-2">
                Tambah Product
            </h2>

            <p class="text-gray-400">
                Tambahkan produk baru ke sistem.
            </p>

        </div>

    </x-modals.modal-header>

    {{-- Body --}}
    <x-modals.modal-body>

        <div class="space-y-6">

            {{-- Product Name --}}
            @include('components.forms.input',[
                'label' => 'Nama Product',
                'name' => 'name',
                'placeholder' => 'Masukkan nama product'
            ])

            {{-- Game --}}
            <div>

                <label class="block mb-3 font-semibold">
                    Game
                </label>

                <select
                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4">

                    <option>Mobile Legends</option>
                    <option>Free Fire</option>
                    <option>PUBG Mobile</option>

                </select>

            </div>

            {{-- Price --}}
            @include('components.forms.input',[
                'label' => 'Harga',
                'name' => 'price',
                'placeholder' => 'Masukkan harga'
            ])

            {{-- Status --}}
            <div>

                <label class="block mb-3 font-semibold">
                    Status
                </label>

                <select
                    class="w-full rounded-2xl bg-white/5 border border-white/10 px-5 py-4">

                    <option>Aktif</option>
                    <option>Nonaktif</option>

                </select>

            </div>

        </div>

    </x-modals.modal-body>

    {{-- Footer --}}
    <x-modals.modal-footer>

        <button
            onclick="closeModal()"
            class="px-6 py-4 rounded-2xl bg-white/5 hover:bg-white/10 transition">

            Cancel

        </button>

        <button
            class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700 transition">

            Simpan Product

        </button>

    </x-modals.modal-footer>

</x-modals.modal>