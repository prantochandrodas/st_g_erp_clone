<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} GMT Item</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="gmtItemForm" method="post" class="md-form"
    action="/Merchandising-Masters/masters-kind-gmtitem/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>GMT Item No *
        <input type="text" name="no" value="{{ $edit?->no }}" required>
    </label>

    <label>GMT Item
        <input type="text" name="name" value="{{ $edit?->name }}">
    </label>

    <label>Title
        <input type="text" name="title" value="{{ $edit?->title }}">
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
