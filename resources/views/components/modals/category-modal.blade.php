<div
    x-data="{ open: false }">

    {{-- Trigger --}}
    <button
        @click="open = true"
        class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

        + Tambah Kategori

    </button>

    {{-- Modal --}}
    <div
        x-show="open"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">

        <div
            @click.away="open = false"
            class="w-full max-w-2xl bg-slate-900 border border-white/10 rounded-[40px] p-10">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-10">

                <div>

                    <h2 class="text-4xl font-black mb-3">
                        Tambah Category
                    </h2>

                    <p class="text-gray-400">
                        Tambahkan kategori game baru.
                    </p>

                </div>

                <button
                    @click="open = false"
                    class="w-12 h-12 rounded-2xl bg-white/5 hover:bg-white/10">

                    ✕

                </button>

            </div>

            {{-- Form --}}
            <form class="space-y-6">

                @include('components.forms.input',[
                    'label' => 'Nama Category',
                    'name' => 'name',
                    'placeholder' => 'Masukkan Nama Category'
                ])

                @include('components.forms.textarea',[
                    'label' => 'Description',
                    'name' => 'description',
                    'placeholder' => 'Masukkan Description'
                ])

                @include('components.forms.select',[
                    'label' => 'Status',
                    'name' => 'status'
                ])

                    <option>Aktif</option>
                    <option>Nonaktif</option>

                @endinclude

                <div class="flex justify-end gap-4 pt-5">

                    <button
                        type="button"
                        @click="open = false"
                        class="px-6 py-4 rounded-2xl border border-white/10 hover:bg-white/5">

                        Cancel

                    </button>

                    <button
                        class="px-6 py-4 rounded-2xl bg-violet-600 hover:bg-violet-700">

                        Simpan Category

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>