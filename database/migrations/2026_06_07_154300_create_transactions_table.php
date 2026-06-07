<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel transaksi utama.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();

            /**
             * Invoice publik yang dapat digunakan untuk cek transaksi.
             *
             * Contoh:
             * INV-20260607-ABC123
             */
            $table
                ->string('invoice_code', 80)
                ->unique();

            /**
             * Token rahasia khusus guest.
             *
             * Token dikirim melalui URL status pembayaran agar transaksi
             * guest tidak dapat dibuka hanya dengan menebak invoice.
             */
            $table
                ->string('guest_token', 64)
                ->unique();

            /**
             * User nullable karena guest dapat melakukan transaksi
             * tanpa membuat akun.
             */
            $table
                ->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table
                ->foreignId('game_id')
                ->constrained('games')
                ->restrictOnDelete();

            $table
                ->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table
                ->foreignId('payment_method_id')
                ->constrained('payment_methods')
                ->restrictOnDelete();

            /**
             * Data akun game tujuan top up.
             */
            $table
                ->string('player_id', 150);

            $table
                ->string('server_id', 150)
                ->nullable();

            /**
             * Email tetap disimpan meskipun transaksi dilakukan
             * oleh guest tanpa login.
             */
            $table
                ->string('customer_email', 255);

            /**
             * Snapshot harga ketika transaksi dibuat.
             */
            $table
                ->decimal('subtotal', 18, 2);

            $table
                ->decimal('admin_fee', 18, 2)
                ->default(0);

            $table
                ->decimal('discount_amount', 18, 2)
                ->default(0);

            $table
                ->decimal('total_price', 18, 2);

            /**
             * Status transaksi top up:
             * pending
             * paid
             * processing
             * success
             * failed
             * expired
             * cancelled
             * refunded
             */
            $table
                ->string('status', 30)
                ->default('pending')
                ->index();

            /**
             * Snapshot kode metode pembayaran.
             *
             * Kolom ini tetap disimpan meskipun payment method
             * kelak diubah atau dinonaktifkan admin.
             */
            $table
                ->string('payment_method_code', 80);

            /**
             * URL pembayaran Midtrans diisi pada tahap integrasi.
             */
            $table
                ->text('payment_url')
                ->nullable();

            /**
             * Snapshot tambahan:
             * - nama game
             * - nama produk
             * - harga
             * - metode pembayaran
             * - data lain yang dibutuhkan provider
             */
            $table
                ->json('metadata_json')
                ->nullable();

            $table
                ->timestamp('expires_at')
                ->nullable()
                ->index();

            $table
                ->timestamp('paid_at')
                ->nullable();

            $table
                ->timestamp('completed_at')
                ->nullable();

            $table->timestamps();

            $table->index([
                'customer_email',
                'created_at',
            ]);

            $table->index([
                'game_id',
                'product_id',
                'status',
            ]);
        });
    }

    /**
     * Menghapus tabel transaksi.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
