<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Buyer</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="pbuyerForm" method="post" class="md-form"
    action="/Merchandising-Masters/masters-kind-pbuyer/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Buyer No *
        <input type="text" name="no" value="{{ $edit?->no }}" required>
    </label>

    <label>Buyer
        <input type="text" name="short_name" value="{{ $edit?->short_name }}">
    </label>

    <label>Buyer Name *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Active
        <select name="is_active">
            <option value="1" @selected($edit?->is_active ?? true)>Yes</option>
            <option value="0" @selected($edit && ! $edit->is_active)>No</option>
        </select>
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
