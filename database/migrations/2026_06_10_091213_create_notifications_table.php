<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel notifikasi bawaan Laravel.
     *
     * Tabel ini dapat dipakai untuk:
     *
     * - perubahan status transaksi
     * - informasi voucher
     * - status membership
     * - keamanan akun
     * - pengumuman sistem
     */
    public function up(): void
    {
        if (
            Schema::hasTable(
                'notifications'
            )
        ) {
            return;
        }

        Schema::create(
            'notifications',
            function (
                Blueprint $table
            ): void {
                $table->uuid(
                    'id'
                );

                $table->string(
                    'type'
                );

                $table->morphs(
                    'notifiable'
                );

                $table->text(
                    'data'
                );

                $table
                    ->timestamp(
                        'read_at'
                    )
                    ->nullable();

                $table->timestamps();

                $table->primary(
                    'id'
                );

                $table->index([
                    'notifiable_type',
                    'notifiable_id',
                    'read_at',
                ]);
            }
        );
    }

    /**
     * Menghapus tabel notifikasi.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'notifications'
        );
    }
};