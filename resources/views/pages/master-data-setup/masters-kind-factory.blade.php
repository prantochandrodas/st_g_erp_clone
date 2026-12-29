@extends('layouts.app')

@section('title', 'Master Data Setup — Company / Factory · ST G-ERP')
@section('heading', 'Master Data Setup — Company / Factory')

@section('page')

    <nav class="md-card md-tabs">
        @foreach ([
            'masters-kind-factory' => 'Company / Factory',
            'masters-kind-floor' => 'Floor',
            'masters-kind-pm' => 'PM / Supervisor',
            'masters-kind-line' => 'Sewing Line',
            'masters-kind-buyer' => 'Buyer',
            'masters-kind-item' => 'Item',
            'masters-kind-merchandiser' => 'Merchandiser',
            'masters-kind-cost' => 'CPM & Working Hour',
            'masters-kind-defaults' => 'Production Defaults',
            'capacity-employees' => 'Employee',
        ] as $slug => $label)
            <a href="{{ url('Master-Data-Setup/' . $slug) }}"
                class="{{ request()->is('Master-Data-Setup/' . $slug) ? 'on' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>

    @php($page = 'Master-Data-Setup/masters-kind-factory')
    @php($canEdit = auth()->user()->canScreen(screen_for($page), 'edit'))

    @if ($canEdit)
        <section class="md-card md-toolbar">
            <button type="button" id="openFactoryModal">Add Company / Factory</button>

        </section>

        <dialog class="md-dialog" id="factoryModal" aria-labelledby="factoryModalTitle">
            <div class="md-dialog-head">
                <h5 id="factoryModalTitle">Add Company / Factory</h5>
                <button type="button" class="close-modal" aria-label="Close">&times;</button>
            </div>

            <form id="factoryForm" method="post" class="md-form"
                action="{{ route('master-data-setup.masters-kind-factory.store') }}">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <label>Code *
                    <input type="text" name="code" id="field_code" required>
                </label>

                <label>Name *
                    <input type="text" name="name" id="field_name" required>
                </label>

                <label>Company No
                    <input type="text" name="company_no" id="field_company_no">
                </label>

                <label>Day starts
                    <input type="text" name="day_start" id="field_day_start" maxlength="10">
                </label>

                <label>Lunch break
                    <input type="text" name="lunch_break" id="field_lunch_break">
                </label>

                <label>Active
                    <select name="is_active" id="field_is_active">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                </label>

                <p id="formMsg" role="alert" class="md-form-error" hidden></p>

                <div class="md-form-actions">
                    <button type="submit" id="submitBtn" data-no-busy="1">Add</button>
                    <button type="button" class="close-modal md-cancel">Cancel</button>
                </div>
            </form>
        </dialog>

        <section class="md-card">
            <a class="md-btn" href="{{ route('master-data-setup.masters-kind-factory.template') }}">Download template</a>
            <form method="post" action="{{ route('master-data-setup.masters-kind-factory.import') }}"
                enctype="multipart/form-data" class="in">
                @csrf
                <input type="file" name="file" accept=".csv" required style="width:auto">
                <button>Import CSV</button>
            </form>
        </section>
    @endif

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
            var token = '{{ csrf_token() }}';
            var storeUrl = '{{ route('master-data-setup.masters-kind-factory.store') }}';
            var editUrlTemplate = '{{ route('master-data-setup.masters-kind-factory.edit', '__ID__') }}';
            var updateUrlTemplate = '{{ route('master-data-setup.masters-kind-factory.update', '__ID__') }}';
            var statusUrlTemplate = '{{ route('master-data-setup.masters-kind-factory.status', '__ID__') }}';

            var modal = document.getElementById('factoryModal');
            var form = document.getElementById('factoryForm');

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
                        name: 'name'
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

            function openCreateModal() {
                if (!modal || !form) return;
                form.reset();
                form.setAttribute('action', storeUrl);
                $('#formMethod').val('POST');
                $('#field_is_active').val('1');
                $('#factoryModalTitle').text('Add Company / Factory');
                $('#submitBtn').text('Add');
                $('#formMsg').prop('hidden', true);
                modal.showModal();
            }

            if (modal) {
                $('#openFactoryModal').on('click', openCreateModal);

                $(document).on('click', '.close-modal', function() {
                    modal.close();
                });

                modal.addEventListener('click', function(event) {
                    if (event.target === modal) modal.close();
                });
            }

            // Add + Update via AJAX in modal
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
                        if (modal) modal.close();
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

            // Load row data and open Edit modal
            $(document).on('click', '.edit', function() {
                if (!modal || !form) return;
                var id = $(this).data('id');
                $('#formMsg').prop('hidden', true);

                $.ajax({
                    url: editUrlTemplate.replace('__ID__', id),
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        var row = response.data;
                        form.setAttribute('action', updateUrlTemplate.replace('__ID__', row
                        .id));
                        $('#formMethod').val('PUT');
                        $('#field_code').val(row.code || '');
                        $('#field_name').val(row.name || '');
                        $('#field_company_no').val(row.company_no || '');
                        $('#field_day_start').val(row.day_start || '');
                        $('#field_lunch_break').val(row.lunch_break || '');
                        $('#field_is_active').val(row.is_active ? '1' : '0');
                        $('#factoryModalTitle').text('Edit Company / Factory');
                        $('#submitBtn').text('Save changes');
                        modal.showModal();
                    },
                    error: showError
                });
            });

            // Toggle active status
            $(document).on('click', '.status-toggle', function() {
                var id = $(this).data('id');

                $.ajax({
                    url: statusUrlTemplate.replace('__ID__', id),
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

            // Delete with SweetAlert2 confirmation
            $(document).on('submit', '.delete-form', function(e) {
                e.preventDefault();
                var deleteForm = $(this);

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
                        url: deleteForm.attr('action'),
                        type: 'POST',
                        data: deleteForm.serialize(),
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
