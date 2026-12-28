@extends('layouts.app')

@section('title', 'Master Data Setup — Company · ST G-ERP')
@section('heading', 'Master Data Setup — Company')

@section('page')
    @include('partials.masters-tabs')

    @php($page = 'Merchandising-Masters/masters-kind-company')
    @php($canEdit = auth()->user()->canScreen(screen_for($page), 'edit'))

    @if ($canEdit)
        <div id="companyFormBox">
            @include('pages.merchandising-masters.company-form', ['edit' => null])
        </div>
        <section class="md-card">
            <a class="md-btn" href="/{{ $page }}/template">Download template</a>
            <form method="post" action="/{{ $page }}/import" enctype="multipart/form-data"
                class="in">
                @csrf
                <input type="file" name="file" accept=".csv" required style="width:auto">
                <button>Import CSV</button>
            </form>
        </section>
    @endif

    <section class="md-card">
        <table id="companyTable" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Company No</th>
                    <th>Company Name</th>
                    <th>Alias</th>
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
            var baseUrl = '/Merchandising-Masters/masters-kind-company';
            var token = '{{ csrf_token() }}';
            var blankForm = $('#companyFormBox').html();

            var table = $('#companyTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 20,
                ajax: '{{ route('merchandising-masters.masters-kind-company.getdata') }}',
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'no',
                        name: 'no'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'alias',
                        name: 'alias',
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

            function showMessage(text, ok) {
                $('#msg').text(text).css('color', ok ? '#047857' : '#b91c1c').prop('hidden', false);
            }

            function showError(xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.errors;
                var message = errors ? Object.values(errors)[0][0] : (xhr.responseJSON && xhr.responseJSON.message);
                showMessage(message || 'Something went wrong!', false);
            }

            // Add + Update
            $(document).on('submit', '#companyForm', function(e) {
                e.preventDefault();

                $.ajax({
                    url: this.getAttribute('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        $('#companyFormBox').html(blankForm);
                        table.ajax.reload(null, false);
                        showMessage(response.message, true);
                    },
                    error: showError
                });
            });

            $(document).on('click', '.edit', function() {
                $.get(baseUrl + '/edit/' + $(this).data('id'), function(html) {
                    $('#companyFormBox').html(html);
                    window.scrollTo(0, 0);
                });
            });

            $(document).on('click', '#cancelEdit', function() {
                $('#companyFormBox').html(blankForm);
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
                        showMessage(response.message, true);
                    },
                    error: showError
                });
            });

            $(document).on('submit', '.delete-form', function() {
                return confirm('Delete korben?');
            });
        });
    </script>
@endpush
