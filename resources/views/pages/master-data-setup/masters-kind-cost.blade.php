@extends('layouts.app')

@section('title', 'Master Data Setup — CPM & Working Hour · ST G-ERP')
@section('heading', 'Master Data Setup — CPM & Working Hour')

@section('page')
    @include('partials.master-data-tabs')

    <section class="md-card md-toolbar">
        <button type="button" id="addCpmRate">Add CPM &amp; Working Hour</button>
    </section>

    <dialog id="cpmRateModal" class="md-dialog">
        <div id="cpmRateFormBox">
            @include('pages.master-data-setup.cost-form', ['edit' => null])
        </div>
    </dialog>

    {{-- Download template ar Import CSV apatoto bondho
    <section class="md-card">
        <a class="md-btn" href="/Master-Data-Setup/masters-kind-cost/template">Download template</a>
        <form method="post" action="/Master-Data-Setup/masters-kind-cost/import" enctype="multipart/form-data"
            class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section>
    --}}

    <section class="md-card">
        <table id="cpmRateTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Factory</th>
                    <th>Effective From</th>
                    <th>CPM (USD/min)</th>
                    <th>Regular Hours</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            var baseUrl = '/Master-Data-Setup/masters-kind-cost';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#cpmRateFormBox').html();
            var modal = document.getElementById('cpmRateModal');

            var table = $('#cpmRateTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('master-data-setup.masters-kind-cost.getdata') }}',
                columns: [{
                        data: null,
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    }, {
                        data: 'factory_id',
                        name: 'factory_id',
                        defaultContent: '',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'effective_from',
                        name: 'effective_from',
                        defaultContent: ''
                    },
                    {
                        data: 'cpm',
                        name: 'cpm',
                        defaultContent: ''
                    },
                    {
                        data: 'regular_hours',
                        name: 'regular_hours',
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
                $('#cpmRateFormBox').html(html);
                modal.showModal();

                // app.js er Today button modal er HTML bodlale kaj kore na, tai abar boshano hocche
                $('#cpmRateFormBox input[type="date"]').each(function() {
                    $(this).next('.today-btn').remove();
                    $(this).after('<button type="button" class="today-btn">Today</button>');
                });

                // dropdown modal er bhitorei rakhte hobe, noyto modal er pichone chole jay
                $('#cpmRateFormBox select').select2({
                    width: '100%',
                    dropdownParent: $(modal)
                });
            }

            $('#addCpmRate').on('click', function() {
                openModal(blankForm);
            });

            // label er default click select2 theke focus kere ney
            $('#cpmRateModal').on('click', 'label .select2', function(e) {
                e.preventDefault();
            });

            $('#cpmRateModal').on('click', '.today-btn', function() {
                var now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                $(this).prev('input[type="date"]').val(now.toISOString().slice(0, 10));
            });

            // field er je kono jaygay click korlei calendar khulbe
            $('#cpmRateModal').on('click', 'input[type="date"]', function() {
                try {
                    this.showPicker();
                } catch (e) {}
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $(document).on('submit', '#cpmRateForm', function(e) {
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
