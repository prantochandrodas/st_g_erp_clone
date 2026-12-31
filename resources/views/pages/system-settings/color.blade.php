@extends('layouts.app')

@section('title', 'System Settings — Color · ST G-ERP')
@section('heading', 'System Settings — Color')

@section('page')
    @can('system-settings.color.create')
        <section class="md-card md-toolbar">
            <button type="button" id="addColor">Add Color</button>
        </section>
    @endcan

    <dialog id="colorModal" class="md-dialog">
        <div id="colorFormBox">
            @include('pages.system-settings.color-form', ['edit' => null])
        </div>
    </dialog>

    {{-- Download template ar Import CSV apatoto bondho
    <section class="md-card">
        <a class="md-btn" href="/System-Settings/color/template">Download template</a>
        <form method="post" action="/System-Settings/color/import" enctype="multipart/form-data"
            class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section>
    --}}

    <section class="md-card">
        <table id="colorTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Color Code</th>
                    <th>Preview</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            var baseUrl = '/System-Settings/color';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#colorFormBox').html();
            var modal = document.getElementById('colorModal');

            var table = $('#colorTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('system-settings.color.getdata') }}',
                columns: [{
                        data: null,
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    }, {
                        data: 'name',
                        name: 'name',
                        defaultContent: ''
                    },
                    {
                        data: 'code',
                        name: 'code',
                        defaultContent: ''
                    },
                    {
                        data: 'preview',
                        name: 'preview',
                        orderable: false,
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
                $('#colorFormBox').html(html);
                modal.showModal();

                // dropdown modal er bhitorei rakhte hobe, noyto modal er pichone chole jay
                $('#colorFormBox select').select2({
                    width: '100%',
                    dropdownParent: $(modal)
                });
            }

            $('#addColor').on('click', function() {
                openModal(blankForm);
            });

            // label er default click select2 theke focus kere ney
            $('#colorModal').on('click', 'label .select2', function(e) {
                e.preventDefault();
            });

            // picker theke color nile code box e boshe, ar hex code likhle picker update hoy
            $(document).on('input', '#colorPicker', function() {
                $('#colorCode').val(this.value.toUpperCase());
            });

            $(document).on('input', '#colorCode', function() {
                if (/^#[0-9a-f]{6}$/i.test(this.value)) {
                    $('#colorPicker').val(this.value);
                }
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $(document).on('submit', '#colorForm', function(e) {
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
