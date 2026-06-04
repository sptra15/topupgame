@extends('layouts.auth')

@section('content')

<div>

    {{-- Header --}}
    <div class="mb-8 text-center">

        <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-violet-500/20 text-5xl">
            ✉️
        </div>

        <span class="mb-5 inline-flex rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-sm font-semibold text-violet-400">
            OTP Verification
        </span>

        <h1 class="text-3xl font-black sm:text-4xl">
            Masukkan Kode OTP
        </h1>

        <p class="mt-3 leading-relaxed text-gray-400">
            Kami telah mengirimkan kode OTP ke email kamu.
        </p>

        <p class="mt-2 font-semibold text-violet-400">
            user@email.com
        </p>

    </div>

    {{-- OTP Form --}}
    <form class="space-y-6">

        <div class="grid grid-cols-6 gap-2 sm:gap-3">

            @for($i = 1; $i <= 6; $i++)

                <input
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    data-otp-input
                    class="h-14 w-full rounded-2xl border border-white/10 bg-white/5 text-center text-xl font-black focus:border-violet-500 focus:outline-none focus:ring-4 focus:ring-violet-500/20 transition sm:h-16 sm:text-2xl">

            @endfor

        </div>

        <button
            type="button"
            onclick="showToast('success','Kode OTP berhasil diverifikasi.'); setTimeout(() => window.location.href='/login', 900)"
            class="w-full rounded-2xl bg-violet-600 px-6 py-4 font-bold transition hover:bg-violet-700">

            Verifikasi OTP

        </button>

    </form>

    {{-- Resend --}}
    <div class="mt-8 text-center">

        <p class="text-sm text-gray-400">
            Belum menerima kode?
        </p>

        <button
            type="button"
            onclick="showToast('info','Kode OTP baru berhasil dikirim.')"
            class="mt-3 font-semibold text-violet-400 transition hover:text-violet-300">

            Kirim ulang kode OTP

        </button>

    </div>

    {{-- Back --}}
    <div class="mt-8 text-center">

        <a
            href="/forgot-password"
            class="text-sm font-semibold text-gray-400 transition hover:text-white">

            ← Kembali

        </a>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function()
    {
        const inputs = Array.from(
            document.querySelectorAll('[data-otp-input]')
        );

        inputs.forEach((input, index) =>
        {
            input.addEventListener('input', function()
            {
                input.value = input.value.replace(/\D/g, '');

                if (input.value && inputs[index + 1])
                {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function(event)
            {
                if (event.key === 'Backspace' && !input.value && inputs[index - 1])
                {
                    inputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', function(event)
            {
                event.preventDefault();

                const pastedValue = event.clipboardData
                    .getData('text')
                    .replace(/\D/g, '')
                    .slice(0, inputs.length);

                pastedValue.split('').forEach((character, characterIndex) =>
                {
                    inputs[characterIndex].value = character;
                });

                const nextIndex = Math.min(pastedValue.length, inputs.length - 1);

                inputs[nextIndex].focus();
            });
        });
    });
</script>

@endsection