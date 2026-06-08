<script>
    window.__sweetAlertFlashMessages = {
        success: @json(session('success')),
        error: @json(session('error')),
        warning: @json(session('warning')),
        validationErrors: @json($errors->all()),
    };
</script>
