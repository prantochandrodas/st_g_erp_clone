<section class="md-card">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Company</h5>
    <form id="companyForm" method="post" class="md-form"
          action="/Merchandising-Masters/masters-kind-company/{{ $edit ? 'update/'.$edit->id : 'store' }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <label>Company No *
            <input type="text" name="no" value="{{ $edit?->no }}" required>
        </label>

        <label>Company Name *
            <input type="text" name="name" value="{{ $edit?->name }}" required>
        </label>

        <label>Alias
            <input type="text" name="alias" value="{{ $edit?->alias }}">
        </label>

        <label>Active
            <select name="is_active">
                <option value="1" @selected($edit?->is_active ?? true)>Yes</option>
                <option value="0" @selected($edit && ! $edit->is_active)>No</option>
            </select>
        </label>

        <div>
            <button>{{ $edit ? 'Save changes' : 'Add' }}</button>
            @if ($edit) <button type="button" id="cancelEdit">Cancel</button> @endif
        </div>
    </form>
</section>
