{{-- Toast Notifications using Toastr.js --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ addslashes($error) }}", "Error");
            @endforeach
        @endif

        @if(session('successMsg'))
            toastr.success("{{ addslashes(session('successMsg')) }}", "Success");
        @endif

        @if(session('success'))
            toastr.success("{{ addslashes(session('success')) }}", "Success");
        @endif

        @if(session('warning'))
            toastr.warning("{{ addslashes(session('warning')) }}", "Warning");
        @endif

        @if(session('infoMsg'))
            toastr.info("{{ addslashes(session('infoMsg')) }}", "Info");
        @endif

        @if(session('error'))
            toastr.error("{{ addslashes(session('error')) }}", "Error");
        @endif
    });
</script>