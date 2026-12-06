@vite('resources/js/filament-swal.js')

@if (session()->has('swal'))
    <script>
        window.__SWAL_FLASH__ = @json(session('swal'));
    </script>
@endif
