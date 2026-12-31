@extends('layouts.app')

@section('title', 'Master Data Setup — Sewing Lines · ST G-ERP')
@section('heading', 'Master Data Setup — Sewing Lines')

@section('page')
    @include('partials.master-data-tabs')

    @can('master-data-setup.masters-kind-line.create')
        <section class="md-card md-toolbar">
            <button type="button" id="addLine">Add Sewing Line</button>
        </section>
    @endcan

    <dialog id="lineModal" class="md-dialog">
        <div id="lineFormBox">
            @include('pages.master-data-setup.line-form', ['edit' => null])
        </div>
    </dialog>

    {{-- Download template ar Import CSV apatoto bondho
    <section class="md-card">
        <a class="md-btn" href="/Master-Data-Setup/masters-kind-line/template">Download template</a>
        <form method="post" action="/Master-Data-Setup/masters-kind-line/import" enctype="multipart/form-data"
            class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section>
    --}}

    <section class="md-card">
        <table id="lineTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Floor</th>
                    <th>Line Code</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Report Sheet</th>
                    <th>Production Manager</th>
                    <th>Sort</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            var baseUrl = '/Master-Data-Setup/masters-kind-line';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#lineFormBox').html();
            var modal = document.getElementById('lineModal');

            var table = $('#lineTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('master-data-setup.masters-kind-line.getdata') }}',
                columns: [{
                        data: null,
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'floor_id',
                        name: 'floor_id',
                        defaultContent: '',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'code',
                        name: 'code',
                        defaultContent: ''
                    },
                    {
                        data: 'name',
                        name: 'name',
                        defaultContent: ''
                    },
                    {
                        data: 'type',
                        name: 'type',
                        defaultContent: ''
                    },
                    {
                        data: 'report_sheet',
                        name: 'report_sheet',
                        defaultContent: ''
                    },
                    {
                        data: 'production_manager_id',
                        name: 'production_manager_id',
                        defaultContent: '',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'sort',
                        name: 'sort',
                        defaultContent: ''
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        defaultContent: '',
                        searchable: false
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
                $('#lineFormBox').html(html);
                modal.showModal();

                // dropdown modal er bhitorei rakhte hobe, noyto modal er pichone chole jay
                $('#lineFormBox select').select2({
                    width: '100%',
                    dropdownParent: $(modal)
                });
            }

            $('#addLine').on('click', function() {
                openModal(blankForm);
            });

            // label er default click select2 theke focus kere ney
            $('#lineModal').on('click', 'label .select2', function(e) {
                e.preventDefault();
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $(document).on('submit', '#lineForm', function(e) {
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

            $(document).on('click', '.status-toggle', function() {
                $.ajax({
                    url: baseUrl + '/status/' + $(this).data('id'),
                    type: 'PUT',
                    data: {
                        _token: token
                    },
                    dataType: 'json',
                    success: function(response) {
                        table.ajax.reload(null, false);
                        showSuccess(response.message);
                    },
                    error: showError
                });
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
