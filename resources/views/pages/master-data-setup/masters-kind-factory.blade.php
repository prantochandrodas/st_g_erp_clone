@extends('layouts.app')

@section('title', 'Master Data Setup — Company / Factory · ST G-ERP')
@section('heading', 'Master Data Setup — Company / Factory')

@section('page')
    @include('partials.master-data-tabs')

    @can('master-data-setup.masters-kind-factory.create')
        <section class="md-card md-toolbar">
            <button type="button" id="addFactory">Add Company / Factory</button>
        </section>
    @endcan
    <dialog id="factoryModal" class="md-dialog">
        <div id="factoryFormBox">
            @include('pages.master-data-setup.factory-form', ['edit' => null])
        </div>
    </dialog>

    {{-- <section class="md-card">
        <a class="md-btn" href="{{ route('master-data-setup.masters-kind-factory.template') }}">Download template</a>
        <form method="post" action="{{ route('master-data-setup.masters-kind-factory.import') }}"
            enctype="multipart/form-data" class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section> --}}

    <section class="md-card">
        <table id="factoryTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Company No</th>
                    <th>Day starts</th>
                    <th>Lunch break</th>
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
            var baseUrl = '/Master-Data-Setup/masters-kind-factory';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#factoryFormBox').html();
            var modal = document.getElementById('factoryModal');

            var table = $('#factoryTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('master-data-setup.masters-kind-factory.getdata') }}',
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
                        data: 'company_no',
                        name: 'company_no',
                        defaultContent: ''
                    },
                    {
                        data: 'day_start',
                        name: 'day_start',
                        defaultContent: ''
                    },
                    {
                        data: 'lunch_break',
                        name: 'lunch_break',
                        defaultContent: ''
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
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
                $('#factoryFormBox').html(html);
                modal.showModal();
            }

            $('#addFactory').on('click', function() {
                openModal(blankForm);
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            modal.addEventListener('click', function(event) {
                if (event.target === modal) modal.close();
            });

            // Add + Update
            $(document).on('submit', '#factoryForm', function(e) {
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
