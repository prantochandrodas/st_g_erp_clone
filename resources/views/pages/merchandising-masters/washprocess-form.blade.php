<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Wash Process</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="washProcessForm" method="post" class="md-form"
    action="/Merchandising-Masters/masters-kind-washprocess/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Wash No *
        <input type="text" name="no" value="{{ $edit?->no }}" required>
    </label>

    <label>Wash Process *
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
