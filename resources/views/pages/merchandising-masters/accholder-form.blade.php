<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} A/C Holder</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="accHolderForm" method="post" class="md-form"
    action="/Merchandising-Masters/masters-kind-accholder/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>A/C Holder No *
        <input type="text" name="no" value="{{ $edit?->no }}" required>
    </label>

    <label>A/C Holder *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Job Title
        <input type="text" name="job_title" value="{{ $edit?->job_title }}">
    </label>

    <label>Department
        <input type="text" name="department" value="{{ $edit?->department }}">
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
