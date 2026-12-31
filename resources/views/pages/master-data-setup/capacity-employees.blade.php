@extends('layouts.app')

@section('title', '10 · Manpower (Employees) · ST G-ERP')
@section('heading', '10 · Manpower (Employees)')

@section('page')
    @include('partials.master-data-tabs')

    @can('master-data-setup.capacity-employees.create')
        <section class="md-card md-toolbar">
            <button type="button" id="addEmployee">Add Employee</button>
        </section>
    @endcan

    <dialog id="employeeModal" class="md-dialog">
        <div id="employeeFormBox">
            @include('pages.master-data-setup.employees-form', ['edit' => null])
        </div>
    </dialog>

    
    {{-- Download template ar Import CSV apatoto bondho
    <section class="md-card">
        <a class="md-btn" href="/Master-Data-Setup/capacity-employees/template">Download template</a>
        <form method="post" action="/Master-Data-Setup/capacity-employees/import" enctype="multipart/form-data"
            class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section>
    --}}

    <section class="md-card">
        <table id="employeeTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Grade</th>
                    <th>Section</th>
                    <th>Floor</th>
                    <th>Line</th>
                    <th>Join date</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            var baseUrl = '/Master-Data-Setup/capacity-employees';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#employeeFormBox').html();
            var modal = document.getElementById('employeeModal');

            var table = $('#employeeTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('master-data-setup.capacity-employees.getdata') }}',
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
                        data: 'employee_id',
                        name: 'employee_id',
                        defaultContent: ''
                    },
                    {
                        data: 'name',
                        name: 'name',
                        defaultContent: ''
                    },
                    {
                        data: 'designation',
                        name: 'designation',
                        defaultContent: ''
                    },
                    {
                        data: 'grade',
                        name: 'grade',
                        defaultContent: ''
                    },
                    {
                        data: 'section',
                        name: 'section',
                        defaultContent: ''
                    },
                    {
                        data: 'floor',
                        name: 'floor',
                        defaultContent: ''
                    },
                    {
                        data: 'line',
                        name: 'line',
                        defaultContent: ''
                    },
                    {
                        data: 'join_date',
                        name: 'join_date',
                        defaultContent: ''
                    },
                    {
                        data: 'phone',
                        name: 'phone',
                        defaultContent: ''
                    },
                    {
                        data: 'status',
                        name: 'status',
                        defaultContent: ''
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
                $('#employeeFormBox').html(html);
                modal.showModal();

                // app.js je Today button boshay seta modal e dorkar nai
                $('#employeeFormBox .today-btn').remove();

                // dropdown modal er bhitorei rakhte hobe, noyto modal er pichone chole jay
                $('#employeeFormBox select').select2({
                    width: '100%',
                    dropdownParent: $(modal)
                });
            }

            $('#addEmployee').on('click', function() {
                openModal(blankForm);
            });

            // label er default click select2 theke focus kere ney
            $('#employeeModal').on('click', 'label .select2', function(e) {
                e.preventDefault();
            });

            // field er je kono jaygay click korlei calendar khulbe
            $('#employeeModal').on('click', 'input[type="date"]', function() {
                try {
                    this.showPicker();
                } catch (e) {}
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $(document).on('submit', '#employeeForm', function(e) {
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
