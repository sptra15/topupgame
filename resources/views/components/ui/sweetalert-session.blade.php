@php
    $sweetAlertType =
        null;

    $sweetAlertTitle =
        null;

    $sweetAlertMessage =
        null;

    if (
        session()->has(
            'success'
        )
    ) {
        $sweetAlertType =
            'success';

        $sweetAlertTitle =
            'Berhasil';

        $sweetAlertMessage =
            session(
                'success'
            );
    } elseif (
        session()->has(
            'error'
        )
    ) {
        $sweetAlertType =
            'error';

        $sweetAlertTitle =
            'Gagal';

        $sweetAlertMessage =
            session(
                'error'
            );
    } elseif (
        session()->has(
            'warning'
        )
    ) {
        $sweetAlertType =
            'warning';

        $sweetAlertTitle =
            'Peringatan';

        $sweetAlertMessage =
            session(
                'warning'
            );
    } elseif (
        $errors->any()
    ) {
        $sweetAlertType =
            'error';

        $sweetAlertTitle =
            'Periksa Kembali Form';

        $sweetAlertMessage =
            $errors->first();
    }
@endphp

@if (
    $sweetAlertType
    && $sweetAlertMessage
)

    @once

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11">
        </script>

    @endonce

    <script>
        document
            .addEventListener(
                'DOMContentLoaded',
                function ()
                {
                    Swal.fire({
                        icon:
                            @js($sweetAlertType),

                        title:
                            @js($sweetAlertTitle),

                        text:
                            @js($sweetAlertMessage),

                        confirmButtonText:
                            'Tutup',

                        background:
                            '#0f172a',

                        color:
                            '#f8fafc',

                        confirmButtonColor:
                            '#7c3aed',

                        customClass: {
                            popup:
                                'rounded-3xl border border-white/10',

                            confirmButton:
                                'rounded-xl px-5 py-3 font-black',
                        },
                    });
                }
            );
    </script>

@endif
