@extends('layouts.app')

@section('title', 'System Settings — Item Category · ST G-ERP')
@section('heading', 'System Settings — Item Category')

@section('page')
    @can('system-settings.item-category.create')
        <section class="md-card md-toolbar">
            <button type="button" id="addItemCategory">Add Item Category</button>
        </section>
    @endcan

    <dialog id="itemCategoryModal" class="md-dialog">
        <div id="itemCategoryFormBox">
            @include('pages.system-settings.item-category-form', ['edit' => null])
        </div>
    </dialog>

    {{-- Download template ar Import CSV apatoto bondho
    <section class="md-card">
        <a class="md-btn" href="/System-Settings/item-category/template">Download template</a>
        <form method="post" action="/System-Settings/item-category/import" enctype="multipart/form-data"
            class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section>
    --}}

    <section class="md-card">
        <table id="itemCategoryTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
        </table>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            var baseUrl = '/System-Settings/item-category';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#itemCategoryFormBox').html();
            var modal = document.getElementById('itemCategoryModal');

            var table = $('#itemCategoryTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('system-settings.item-category.getdata') }}',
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
                        data: 'description',
                        name: 'description',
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
                $('#itemCategoryFormBox').html(html);
                modal.showModal();

                // dropdown modal er bhitorei rakhte hobe, noyto modal er pichone chole jay
                $('#itemCategoryFormBox select').select2({
                    width: '100%',
                    dropdownParent: $(modal)
                });
            }

            $('#addItemCategory').on('click', function() {
                openModal(blankForm);
            });

            // label er default click select2 theke focus kere ney
            $('#itemCategoryModal').on('click', 'label .select2', function(e) {
                e.preventDefault();
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $(document).on('submit', '#itemCategoryForm', function(e) {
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
