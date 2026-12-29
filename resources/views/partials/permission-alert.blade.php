@if (session('permission_error'))
    @if (! $__env->hasSection('page'))
        {{-- Dashboard-er moto page-e SweetAlert age theke load hoy na --}}
        <script src="{{ asset('assets/js/sweetalert2.all.min.js') }}"></script>
    @endif
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Access Denied',
            text: @json(session('permission_error'))
        });
    </script>
@endif
