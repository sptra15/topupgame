@extends('layouts.public')

@section('content')

<section class="py-16">

    <div class="max-w-7xl mx-auto px-4 space-y-10">

        <div>

            <h1 class="text-4xl sm:text-5xl font-black mb-4">
                UI State Test
            </h1>

            <p class="text-gray-400">
                Halaman untuk mengecek empty, error, success, loading, dan skeleton state.
            </p>

        </div>

        <x-ui.card>

            <x-ui.section-header
                title="Empty State"
                description="Tampilan ketika data kosong."/>

            <x-states.empty-state
                icon="📭"
                title="Belum Ada Transaksi"
                description="User ini belum memiliki transaksi top up."
                buttonText="Top Up Sekarang"
                buttonHref="/games"/>

        </x-ui.card>

        <x-ui.card>

            <x-ui.section-header
                title="Error State"
                description="Tampilan ketika terjadi error."/>

            <x-states.error-state
                icon="⚠️"
                title="Gagal Memuat Data"
                description="Terjadi masalah saat mengambil data dari server."
                buttonText="Coba Lagi"
                buttonHref="/ui-test/states"/>

        </x-ui.card>

        <x-ui.card>

            <x-ui.section-header
                title="Success State"
                description="Tampilan ketika aksi berhasil."/>

            <x-states.success-state
                icon="✅"
                title="Pembayaran Berhasil"
                description="Transaksi kamu berhasil diproses."
                buttonText="Cek Transaksi"
                buttonHref="/cek-transaksi"/>

        </x-ui.card>

        <x-ui.card>

            <x-ui.section-header
                title="Loading State"
                description="Tampilan saat data dimuat."/>

            <x-states.loading-state
                title="Memuat Transaksi"
                description="Mohon tunggu, kami sedang mengambil data transaksi."/>

        </x-ui.card>

        <x-ui.card>

            <x-ui.section-header
                title="Table Skeleton"
                description="Skeleton untuk tabel admin."/>

            <x-skeletons.table-skeleton
                rows="5"
                columns="6"/>

        </x-ui.card>

        <x-ui.card>

            <x-ui.section-header
                title="Game Skeleton"
                description="Skeleton untuk daftar game."/>

            <x-skeletons.game-skeleton
                count="4"/>

        </x-ui.card>

    </div>

</section>

@endsection