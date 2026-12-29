@extends('layouts.app')

@section('title', 'Master Data Setup — Season · ST G-ERP')
@section('heading', 'Master Data Setup — Season')

@section('page')
    @include('partials.masters-tabs')

    @php($permUser = auth()->user())
    @php($canCreate = $permUser->canMenu('Merchandising-Masters/masters-kind-season', 'create'))
    @php($canEdit = $permUser->canMenu('Merchandising-Masters/masters-kind-season', 'edit'))

    @if ($canCreate)
        <section class="md-card md-toolbar">
        <button type="button" id="addSeason">Add Season</button>
    </section>
    @endif

    @if ($canCreate || $canEdit)
        <dialog id="seasonModal" class="md-dialog">
        <div id="seasonFormBox">
            @include('pages.merchandising-masters.season-form', ['edit' => null])
        </div>
    </dialog>
    @endif

    {{-- Download template ar Import CSV apatoto bondho
    <section class="md-card">
        <a class="md-btn" href="/Merchandising-Masters/masters-kind-season/template">Download template</a>
        <form method="post" action="/Merchandising-Masters/masters-kind-season/import" enctype="multipart/form-data"
            class="in">
            @csrf
            <input type="file" name="file" accept=".csv" required style="width:auto">
            <button>Import CSV</button>
        </form>
    </section>
    --}}

    <section class="md-card">
        <table id="seasonTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Buyer</th>
                    <th>Season No</th>
                    <th>Season</th>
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
            var baseUrl = '/Merchandising-Masters/masters-kind-season';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#seasonFormBox').html();
            var modal = document.getElementById('seasonModal');

            var table = $('#seasonTable').DataTable({
                processing: true,
                serverSide: true,
                order: [],
                pageLength: 20,
                ajax: '{{ route('merchandising-masters.masters-kind-season.getdata') }}',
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
                    { data: 'pbuyer_id', name: 'pbuyer_id', orderable: false, searchable: false },
                    { data: 'no', name: 'no' },
                    { data: 'name', name: 'name' },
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

            function openModal(html) {
                $('#seasonFormBox').html(html);
                modal.showModal();

                // dropdown modal er bhitorei rakhte hobe, noyto modal er pichone chole jay
                $('#seasonFormBox select').select2({
                    width: '100%',
                    dropdownParent: $(modal)
                });
            }

            $('#addSeason').on('click', function() {
                openModal(blankForm);
            });

            // label er default click select2 theke focus kere ney
            $('#seasonModal').on('click', 'label .select2', function(e) {
                e.preventDefault();
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $(document).on('submit', '#seasonForm', function(e) {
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
