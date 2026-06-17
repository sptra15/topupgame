<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel invoice deposit wallet customer.
     *
     * Alur deposit:
     *
     * 1. Customer memilih nominal deposit.
     * 2. Sistem membuat wallet_deposit berstatus pending.
     * 3. Sistem meminta Snap Token kepada Midtrans.
     * 4. Customer membayar melalui popup Midtrans.
     * 5. Webhook Midtrans memverifikasi pembayaran.
     * 6. WalletService menambahkan saldo customer.
     * 7. Mutasi saldo disimpan pada wallet_transactions.
     * 8. wallet_transaction_id dihubungkan ke deposit.
     */
    public function up(): void
    {
        /**
         * Perlindungan tambahan untuk development lokal.
         *
         * Migration tidak mencoba membuat ulang tabel jika tabel
         * sudah tersedia akibat percobaan sebelumnya.
         */
        if (
            Schema::hasTable(
                'wallet_deposits'
            )
        ) {
            return;
        }

        Schema::create(
            'wallet_deposits',
            function (
                Blueprint $table
            ): void {
                $table->id();

                /**
                 * Kode invoice unik yang dikirim sebagai order_id
                 * kepada Midtrans.
                 *
                 * Contoh:
                 *
                 * DEP-20260611-120530-A7B9XZ
                 */
                $table
                    ->string(
                        'invoice_code',
                        100
                    )
                    ->unique();

                /**
                 * Customer pemilik invoice deposit.
                 *
                 * Deposit wallet hanya tersedia untuk akun login.
                 */
                $table
                    ->foreignId(
                        'user_id'
                    )
                    ->constrained(
                        'users'
                    )
                    ->cascadeOnDelete();

                /**
                 * Mutasi saldo yang tercipta setelah pembayaran
                 * deposit berhasil.
                 *
                 * Kolom nullable karena mutasi belum tersedia ketika
                 * invoice masih berstatus pending.
                 *
                 * Satu deposit hanya boleh terhubung dengan satu
                 * wallet transaction.
                 */
                $table
                    ->foreignId(
                        'wallet_transaction_id'
                    )
                    ->nullable()
                    ->constrained(
                        'wallet_transactions'
                    )
                    ->nullOnDelete();

                /**
                 * Status invoice deposit:
                 *
                 * - pending
                 * - paid
                 * - expired
                 * - cancelled
                 * - failed
                 * - refunded
                 */
                $table
                    ->string(
                        'status',
                        30
                    )
                    ->default(
                        'pending'
                    );

                /**
                 * Nominal deposit yang dibayar customer.
                 */
                $table
                    ->decimal(
                        'amount',
                        15,
                        2
                    );

                /**
                 * Snap Token digunakan untuk membuka popup Midtrans
                 * pada halaman website tanpa berpindah halaman.
                 */
                $table
                    ->text(
                        'snap_token'
                    )
                    ->nullable();

                /**
                 * Payment URL tetap disimpan sebagai fallback.
                 *
                 * Jika popup bermasalah, URL dapat dipakai untuk
                 * membuka halaman pembayaran secara langsung.
                 */
                $table
                    ->text(
                        'payment_url'
                    )
                    ->nullable();

                /**
                 * ID transaksi yang diterima dari Midtrans melalui
                 * webhook.
                 */
                $table
                    ->string(
                        'midtrans_transaction_id',
                        150
                    )
                    ->nullable();

                /**
                 * Metode pembayaran aktual dari Midtrans.
                 *
                 * Contoh:
                 *
                 * - qris
                 * - bank_transfer
                 * - gopay
                 * - credit_card
                 */
                $table
                    ->string(
                        'payment_type',
                        100
                    )
                    ->nullable();

                /**
                 * Waktu pembayaran berhasil diterima.
                 */
                $table
                    ->timestamp(
                        'paid_at'
                    )
                    ->nullable();

                /**
                 * Waktu saldo benar-benar ditambahkan ke wallet.
                 *
                 * credited_at menjadi perlindungan idempotency.
                 *
                 * Webhook berulang tidak boleh menambahkan saldo
                 * customer lebih dari satu kali.
                 */
                $table
                    ->timestamp(
                        'credited_at'
                    )
                    ->nullable();

                /**
                 * Batas waktu pembayaran invoice.
                 */
                $table
                    ->timestamp(
                        'expires_at'
                    )
                    ->nullable();

                /**
                 * Metadata fleksibel untuk menyimpan payload gateway,
                 * notification flag, error message, dan audit data.
                 */
                $table
                    ->json(
                        'metadata'
                    )
                    ->nullable();

                $table->timestamps();

                /**
                 * Satu deposit hanya boleh menghasilkan satu mutasi
                 * wallet.
                 *
                 * PostgreSQL tetap mengizinkan banyak nilai NULL.
                 */
                $table->unique(
                    'wallet_transaction_id'
                );

                /**
                 * Midtrans transaction ID tidak boleh terhubung
                 * dengan dua invoice berbeda.
                 *
                 * PostgreSQL mengizinkan beberapa nilai NULL sebelum
                 * webhook diterima.
                 */
                $table->unique(
                    'midtrans_transaction_id'
                );

                /**
                 * Mempercepat halaman riwayat deposit milik customer.
                 */
                $table->index([
                    'user_id',
                    'status',
                ]);

                /**
                 * Mempercepat scheduler pencarian invoice pending
                 * yang telah melewati batas waktu.
                 */
                $table->index([
                    'status',
                    'expires_at',
                ]);

                /**
                 * Mempercepat halaman histori deposit customer.
                 */
                $table->index([
                    'user_id',
                    'created_at',
                ]);
            }
        );
    }

    /**
     * Menghapus tabel invoice deposit wallet.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'wallet_deposits'
        );
    }
};
