<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Merchandiser</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="merchandiserForm" method="post" class="md-form" action="/Master-Data-Setup/masters-kind-merchandiser/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Name *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>User No
        <input type="text" name="user_no" value="{{ $edit?->user_no }}">
    </label>

    <label>User Name
        <input type="text" name="user_name" value="{{ $edit?->user_name }}">
    </label>

    <label>Emp ID
        <input type="text" name="emp_id" value="{{ $edit?->emp_id }}">
    </label>

    <label>Designation
        <input type="text" name="designation" value="{{ $edit?->designation }}">
    </label>

    <label>Department
        <input type="text" name="department" value="{{ $edit?->department }}">
    </label>

    <label>A/C Holder
        <input type="text" name="acc_holder" value="{{ $edit?->acc_holder }}">
    </label>

    <label>Phone
        <input type="text" name="phone" value="{{ $edit?->phone }}">
    </label>

    <label>Email
        <input type="email" name="email" value="{{ $edit?->email }}">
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
