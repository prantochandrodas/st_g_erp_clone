@extends('layouts.app')

@section('title', 'Master Data Setup — Currency · ST G-ERP')
@section('heading', 'Master Data Setup — Currency')

@section('page')
    @include('partials.masters-tabs')

    @php($page = 'Merchandising-Masters/masters-kind-currency')
    @php($permUser = auth()->user())
    @php($canCreate = $permUser->canMenu($page, 'create'))
    @php($canEdit = $permUser->canMenu($page, 'edit'))
    @php($canTemplate = $permUser->canMenu($page, 'template'))
    @php($canImport = $permUser->canMenu($page, 'import'))

    @if ($canCreate)
        <section class="md-card md-toolbar">
            <button type="button" id="openCurrencyModal">Add Currency</button>
        </section>
    @endif

    @if ($canCreate || $canEdit)
        <dialog class="md-dialog" id="currencyModal" aria-labelledby="currencyModalTitle">
            <div class="md-dialog-head">
                <h5 id="currencyModalTitle">Add Currency</h5>
                <button type="button" class="close-modal" aria-label="Close">&times;</button>
            </div>

            <form id="currencyForm" method="post" class="md-form"
                action="{{ route('merchandising-masters.masters-kind-currency.store') }}">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <label>Currency No *
                    <input type="text" name="no" id="field_no" required>
                </label>

                <label>Currency *
                    <input type="text" name="name" id="field_name" required>
                </label>

                <label>ISO
                    <input type="text" name="iso" id="field_iso">
                </label>

                <label>Rate
                    <input type="number" step="any" name="rate" id="field_rate">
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
    @endif

    @if ($canTemplate || $canImport)
        <section class="md-card">
            @if ($canTemplate)
                <a class="md-btn" href="{{ route('merchandising-masters.masters-kind-currency.template') }}">Download template</a>
            @endif
            @if ($canImport)
                <form method="post" action="{{ route('merchandising-masters.masters-kind-currency.import') }}"
                enctype="multipart/form-data" class="in">
                @csrf
                <input type="file" name="file" accept=".csv" required style="width:auto">
                <button>Import CSV</button>
            </form>
            @endif
        </section>
    @endif

    <section class="md-card">
        <table id="currencyTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Currency No</th>
                    <th>Currency</th>
                    <th>ISO</th>
                    <th>Rate</th>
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
            var storeUrl = '{{ route('merchandising-masters.masters-kind-currency.store') }}';
            var editUrlTemplate = '{{ route('merchandising-masters.masters-kind-currency.edit', '__ID__') }}';
            var updateUrlTemplate = '{{ route('merchandising-masters.masters-kind-currency.update', '__ID__') }}';
            var statusUrlTemplate = '{{ route('merchandising-masters.masters-kind-currency.status', '__ID__') }}';

            var modal = document.getElementById('currencyModal');
            var form = document.getElementById('currencyForm');

            var table = $('#currencyTable').DataTable({
                processing: true,
                serverSide: true,
                order: [],
                pageLength: 20,
                ajax: '{{ route('merchandising-masters.masters-kind-currency.getdata') }}',
                columns: [
                    {
                        data: null,
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    { data: 'no', name: 'no' },
                    { data: 'name', name: 'name' },
                    { data: 'iso', name: 'iso', defaultContent: '' },
                    { data: 'rate', name: 'rate', defaultContent: '' },
                    { data: 'is_active', name: 'is_active', searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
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
                $('#currencyModalTitle').text('Add Currency');
                $('#submitBtn').text('Add');
                $('#formMsg').prop('hidden', true);
                modal.showModal();
            }

            if (modal) {
                $('#openCurrencyModal').on('click', openCreateModal);

                $(document).on('click', '.close-modal', function() {
                    modal.close();
                });

                modal.addEventListener('click', function(event) {
                    if (event.target === modal) modal.close();
                });
            }

            // Add + Update via AJAX in modal
            $(document).on('submit', '#currencyForm', function(e) {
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
                        form.setAttribute('action', updateUrlTemplate.replace('__ID__', row.id));
                        $('#formMethod').val('PUT');
                        $('#field_no').val(row.no || '');
                        $('#field_name').val(row.name || '');
                        $('#field_iso').val(row.iso || '');
                        $('#field_rate').val(row.rate ?? '');
                        $('#field_is_active').val(row.is_active ? '1' : '0');
                        $('#currencyModalTitle').text('Edit Currency');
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
                    data: { _token: token },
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
