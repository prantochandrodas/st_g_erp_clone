{{-- Buyer, Buyer Dept. ar Season er shared CRUD --}}
@include('partials.masters-tabs')

<section class="md-card md-toolbar">
    <button type="button" id="crudAdd">Add {{ $def['title'] }}</button>
</section>

<dialog id="crudModal" class="md-dialog">
    <div class="md-dialog-head">
        <h5 id="crudTitle"></h5>
        <button type="button" class="close-modal" aria-label="Close">&times;</button>
    </div>
    <form id="crudForm" method="post" class="md-form">
        @csrf
        <input type="hidden" name="_method" value="POST">

        @foreach ($def['fields'] as $name => $f)
            <label>{{ $f['label'] }}{{ $f['required'] ? ' *' : '' }}
                @if ($f['type'] === 'bool')
                    <select name="{{ $name }}">
                        <option value="1">Yes</option>
                        <option value="0">No</option>
                    </select>
                @elseif (isset($options[$name]))
                    <select name="{{ $name }}" @required($f['required'])>
                        <option value="">Select {{ $f['label'] }}</option>
                        @foreach ($options[$name] as $id => $label)
                            <option value="{{ $id }}">{{ $label }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="{{ $f['type'] }}" name="{{ $name }}" @required($f['required'])>
                @endif
            </label>
        @endforeach

        <p id="formMsg" role="alert" class="md-form-error" hidden></p>

        <div class="md-form-actions">
            <button type="submit" id="crudSave" data-no-busy="1">Add</button>
            <button type="button" class="close-modal md-cancel">Cancel</button>
        </div>
    </form>
</dialog>

{{-- Download template ar Import CSV apatoto bondho
<section class="md-card">
    <a class="md-btn" href="/{{ $page }}/template">Download template</a>
    <form method="post" action="/{{ $page }}/import" enctype="multipart/form-data" class="in">
        @csrf
        <input type="file" name="file" accept=".csv" required style="width:auto">
        <button>Import CSV</button>
    </form>
</section>
--}}

<section class="md-card" id="crudList">
    <form method="get" action="/{{ $page }}" style="max-width:320px">
        <input type="search" name="q" value="{{ $q }}" placeholder="Search...">
    </form>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                @foreach ($def['fields'] as $f)
                    <th>{{ $f['label'] }}</th>
                @endforeach
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    @foreach ($def['fields'] as $name => $f)
                        <td>{{ $f['type'] === 'bool' ? ($row->$name ? 'Yes' : 'No') : (isset($options[$name]) ? ($options[$name][$row->$name] ?? '—') : $row->$name) }}</td>
                    @endforeach
                    <td>
                        <button type="button" class="crud-edit" data-id="{{ $row->id }}"
                            data-row="{{ json_encode($row->only(array_keys($def['fields']))) }}">Edit</button>
                        <form method="post" action="/{{ $page }}/{{ $row->id }}" class="in crud-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" data-no-busy="1" style="background:#b91c1c">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($def['fields']) + 2 }}">Kono record nei.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <p>Total {{ $rows->total() }} records · Page {{ $rows->currentPage() }} / {{ $rows->lastPage() }}
        @if ($rows->previousPageUrl())
            <a href="{{ $rows->previousPageUrl() }}">← Previous</a>
        @endif
        @if ($rows->hasMorePages())
            <a href="{{ $rows->nextPageUrl() }}">Next →</a>
        @endif
    </p>
</section>

@push('scripts')
    <script>
        $(function() {
            var baseUrl = '/{{ $page }}';
            var title = @json($def['title']);
            var modal = document.getElementById('crudModal');
            var form = document.getElementById('crudForm');

            function openModal(id, row) {
                form.reset();
                form.setAttribute('action', id ? baseUrl + '/' + id : baseUrl);
                form.elements['_method'].value = id ? 'PUT' : 'POST';

                $.each(row || {}, function(name, value) {
                    if (typeof value === 'boolean') {
                        value = value ? 1 : 0;
                    }
                    form.elements[name].value = value === null ? '' : value;
                });

                $('#crudTitle').text((id ? 'Edit ' : 'Add ') + title);
                $('#crudSave').text(id ? 'Save changes' : 'Add');
                $('#formMsg').prop('hidden', true);
                modal.showModal();
            }

            function errorText(xhr) {
                var errors = xhr.responseJSON && xhr.responseJSON.errors;
                var message = errors ? Object.values(errors)[0][0] : (xhr.responseJSON && xhr.responseJSON.message);
                return message || 'Something went wrong!';
            }

            function done(response) {
                $('#crudList').load(window.location.href + ' #crudList > *');
                Swal.fire({
                    icon: 'success',
                    title: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            }

            $('#crudAdd').on('click', function() {
                openModal();
            });

            $(document).on('click', '.crud-edit', function() {
                openModal($(this).data('id'), $(this).data('row'));
            });

            $(document).on('click', '.close-modal', function() {
                modal.close();
            });

            // Add + Update
            $('#crudForm').on('submit', function(e) {
                e.preventDefault();
                var button = $('#crudSave').prop('disabled', true);
                $('#formMsg').prop('hidden', true);

                $.ajax({
                    url: this.getAttribute('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        modal.close();
                        done(response);
                    },
                    error: function(xhr) {
                        $('#formMsg').text(errorText(xhr)).prop('hidden', false);
                    },
                    complete: function() {
                        button.prop('disabled', false);
                    }
                });
            });

            // Delete
            $(document).on('submit', '.crud-delete', function(e) {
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
                        success: done,
                        error: function(xhr) {
                            Swal.fire({ icon: 'error', title: 'Oops...', text: errorText(xhr) });
                        }
                    });
                });
            });
        });
    </script>
@endpush
