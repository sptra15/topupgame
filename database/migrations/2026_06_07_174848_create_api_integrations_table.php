<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel konfigurasi integrasi API global.
     */
    public function up(): void
    {
        Schema::create('api_integrations', function (Blueprint $table): void {
            $table->id();

            /**
             * Nama service bersifat unik.
             *
             * Nilai awal:
             * - midtrans
             * - digiflazz
             */
            $table
                ->string('service', 80)
                ->unique();

            $table
                ->string('label', 120);

            /**
             * Credential disimpan sebagai encrypted array.
             *
             * Gunakan TEXT, bukan JSON, karena data yang masuk ke database
             * sudah berbentuk ciphertext hasil enkripsi Laravel.
             */
            $table
                ->text('credentials')
                ->nullable();

            /**
             * Secret khusus untuk verifikasi webhook Digiflazz.
             *
             * Nilai ini juga disimpan terenkripsi.
             */
            $table
                ->text('webhook_secret')
                ->nullable();

            /**
             * Opsi tambahan non-rahasia.
             *
             * Contoh:
             * timeout
             * auto_sync
             * sync_interval_minutes
             */
            $table
                ->json('options')
                ->nullable();

            /**
             * Midtrans memakai Sandbox dan Production.
             *
             * Digiflazz tidak mempunyai mode Sandbox penuh seperti
             * Midtrans, tetapi field ini tetap tersedia agar struktur
             * konfigurasi konsisten.
             */
            $table
                ->boolean('is_sandbox')
                ->default(true);

            $table
                ->boolean('is_active')
                ->default(false)
                ->index();

            /**
             * Informasi test connection terakhir.
             */
            $table
                ->timestamp('last_tested_at')
                ->nullable();

            $table
                ->string('last_test_status', 30)
                ->nullable();

            $table
                ->text('last_test_message')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel konfigurasi API.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_integrations');
    }
};
