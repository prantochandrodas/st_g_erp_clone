@extends('layouts.app')

@section('title', 'System Settings — Order Process · ST G-ERP')
@section('heading', 'System Settings — Order Process')

@section('page')
    @can('system-settings.order-process.create')
        <section class="md-card md-toolbar">
            <button type="button" id="addOrderProcess">Add Order Process</button>
        </section>
    @endcan

    <dialog id="orderProcessModal" class="md-dialog">
        <div id="orderProcessFormBox">
            @include('pages.system-settings.order-process-form', ['edit' => null])
        </div>
    </dialog>

    {{-- Download template ar Import CSV apatoto bondho
    <section class="md-card">
        <a class="md-btn" href="/System-Settings/order-process/template">Download template</a>
        <form method="post" action="/System-Settings/order-process/import" enctype="multipart/form-data"
            class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section>
    --}}

    <section class="md-card">
        <table id="orderProcessTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Process No</th>
                    <th>Process Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            var baseUrl = '/System-Settings/order-process';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#orderProcessFormBox').html();
            var modal = document.getElementById('orderProcessModal');

            var table = $('#orderProcessTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('system-settings.order-process.getdata') }}',
                columns: [{
                        data: null,
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    }, {
                        data: 'process_no',
                        name: 'process_no'
                    },
                    {
                        data: 'process_name',
                        name: 'process_name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            function showSuccess(text) {
                Swal.fire({
                    icon: 'success',
                    title: text,
                    timer: 2000,
                    showConfirmButton: false
                });
            }

            function errorText(xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.errors;
                var message = errors ? Object.values(errors)[0][0] : (xhr.responseJSON && xhr.responseJSON.message);
                return message || 'Something went wrong!';
            }

            function showError(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: errorText(xhr)
                });
            }

            function openModal(html) {
                $('#orderProcessFormBox').html(html);
                modal.showModal();

                // dropdown modal er bhitorei rakhte hobe, noyto modal er pichone chole jay
                $('#orderProcessFormBox select').select2({
                    width: '100%',
                    dropdownParent: $(modal)
                });
            }

            $('#addOrderProcess').on('click', function() {
                openModal(blankForm);
            });

            // label er default click select2 theke focus kere ney
            $('#orderProcessModal').on('click', 'label .select2', function(e) {
                e.preventDefault();
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $(document).on('submit', '#orderProcessForm', function(e) {
                e.preventDefault();
                $('#formMsg').prop('hidden', true);
                var button = $(this).find('[type=submit]').prop('disabled', true);

                $.ajax({
                    url: this.getAttribute('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        modal.close();
                        table.ajax.reload(null, false);
                        showSuccess(response.message);
                    },
                    complete: function() {
                        button.prop('disabled', false);
                    },
                    error: function(xhr) {
                        $('#formMsg').text(errorText(xhr)).prop('hidden', false);
                    }
                });
            });

            $(document).on('click', '.edit', function() {
                $.get(baseUrl + '/edit/' + $(this).data('id'), openModal).fail(showError);
            });

            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();
                var form = $(this);

                Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'Delete korle ar ferot ana jabe na!',
                    showCancelButton: true,
                    confirmButtonColor: '#b91c1c',
                    confirmButtonText: 'Yes, delete it!'
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),
                        dataType: 'json',
                        success: function(response) {
                            table.ajax.reload(null, false);
                            showSuccess(response.message);
                        },
                        error: showError
                    });
                });
            });
        });
    </script>
@endpush
