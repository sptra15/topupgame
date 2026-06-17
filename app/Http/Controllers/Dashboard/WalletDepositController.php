<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreWalletDepositRequest;
use App\Models\User;
use App\Models\WalletDeposit;
use App\Services\WalletDepositMidtransService;
use App\Services\WalletDepositService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class WalletDepositController extends Controller
{
    /**
     * Service deposit wallet dan konfigurasi Snap Midtrans
     * di-inject otomatis oleh Laravel.
     */
    public function __construct(
        private readonly WalletDepositService $walletDepositService,
        private readonly WalletDepositMidtransService $midtransService,
    ) {
    }

    /**
     * Membuat invoice deposit wallet baru.
     *
     * Alur:
     *
     * 1. nominal divalidasi oleh StoreWalletDepositRequest
     * 2. invoice wallet_deposits dibuat
     * 3. Snap Token diminta kepada Midtrans
     * 4. customer diarahkan ke halaman detail invoice
     * 5. halaman detail membuka popup Snap JS
     */
    public function store(
        StoreWalletDepositRequest $request
    ): RedirectResponse {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        /**
         * Super admin hanya membuka customer dashboard untuk preview.
         *
         * Jangan izinkan pembuatan invoice asli melalui akun preview.
         */
        abort_if(
            $user->hasRole(
                'super_admin'
            ),
            403,
            'Deposit wallet tidak tersedia dalam mode preview super admin.'
        );

        try {
            $walletDeposit =
                $this
                    ->walletDepositService
                    ->createDeposit(
                        user:
                            $user,

                        amount:
                            $request->amount(),
                    );

            return redirect()
                ->route(
                    'dashboard.wallet.deposits.show',
                    $walletDeposit
                )
                ->with(
                    'success',
                    'Invoice deposit berhasil dibuat. Selesaikan pembayaran melalui popup Midtrans.'
                );
        } catch (
            ValidationException $exception
        ) {
            /**
             * Kembalikan pesan validasi seperti:
             *
             * - integrasi Midtrans belum aktif
             * - Client Key belum tersedia
             * - Server Key belum tersedia
             * - invoice gagal dibuat
             */
            return back()
                ->withInput()
                ->withErrors(
                    $exception->errors()
                );
        } catch (
            Throwable $exception
        ) {
            report(
                $exception
            );

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Invoice deposit belum dapat dibuat. Periksa konfigurasi Midtrans atau coba kembali beberapa saat lagi.'
                );
        }
    }

    /**
     * Menampilkan detail invoice deposit wallet.
     *
     * Halaman ini digunakan untuk:
     *
     * - melihat status deposit
     * - melihat nominal
     * - membuka popup Snap Midtrans
     * - membuka payment URL fallback
     * - melihat waktu pembayaran
     * - melihat waktu saldo dikreditkan
     */
    public function show(
        Request $request,
        WalletDeposit $walletDeposit
    ): View {
        /** @var User|null $user */
        $user = $request->user();

        abort_unless(
            $user instanceof User,
            403
        );

        /**
         * Invoice hanya boleh dilihat oleh customer pemiliknya.
         */
        abort_unless(
            (int) $walletDeposit->user_id
            ===
            (int) $user->id,
            403
        );

        /**
         * Muat relasi yang dibutuhkan tampilan.
         */
        $walletDeposit->loadMissing([
            'user',
            'walletTransaction',
        ]);

        $clientKey =
            null;

        $snapScriptUrl =
            null;

        $paymentConfigError =
            null;

        /**
         * Konfigurasi Snap hanya diperlukan jika invoice masih dapat
         * dibayar.
         *
         * Invoice paid, expired, cancelled, failed, dan refunded
         * tetap dapat dibuka tanpa meminta konfigurasi Midtrans lagi.
         */
        if (
            $walletDeposit->canPay()
            &&
            ! $user->hasRole(
                'super_admin'
            )
        ) {
            try {
                $clientKey =
                    $this
                        ->midtransService
                        ->clientKey();

                $snapScriptUrl =
                    $this
                        ->midtransService
                        ->snapScriptUrl();
            } catch (
                ValidationException $exception
            ) {
                $paymentConfigError =
                    collect(
                        $exception->errors()
                    )
                        ->flatten()
                        ->first()
                    ??
                    'Konfigurasi pembayaran Midtrans belum lengkap.';
            } catch (
                Throwable $exception
            ) {
                report(
                    $exception
                );

                $paymentConfigError =
                    'Konfigurasi pembayaran Midtrans belum dapat dimuat.';
            }
        }

        return view(
            'pages.dashboard.wallet-deposits.show',
            [
                'title' =>
                    'Detail Deposit Wallet - IBAYSTORE',

                'walletDeposit' =>
                    $walletDeposit,

                /**
                 * Digunakan Blade untuk menentukan apakah tombol
                 * popup pembayaran boleh ditampilkan.
                 */
                'canPay' =>
                    $walletDeposit->canPay()
                    &&
                    ! $user->hasRole(
                        'super_admin'
                    ),

                /**
                 * Client Key aman diberikan kepada browser.
                 *
                 * Server Key tidak pernah dikirim ke view.
                 */
                'midtransClientKey' =>
                    $clientKey,

                'midtransSnapScriptUrl' =>
                    $snapScriptUrl,

                'paymentConfigError' =>
                    $paymentConfigError,

                'isSuperAdminPreview' =>
                    $user->hasRole(
                        'super_admin'
                    ),
            ]
        );
    }
}
