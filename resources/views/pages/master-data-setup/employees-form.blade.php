<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Employee</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="employeeForm" method="post" class="md-form" action="/Master-Data-Setup/capacity-employees/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Employee ID *
        <input type="text" name="employee_id" value="{{ $edit?->employee_id }}" required>
    </label>

    <label>Name *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Designation
        <input type="text" name="designation" value="{{ $edit?->designation }}">
    </label>

    <label>Grade
        <input type="text" name="grade" value="{{ $edit?->grade }}">
    </label>

    <label>Section
        <input type="text" name="section" value="{{ $edit?->section }}">
    </label>

    <label>Floor
        <input type="text" name="floor" value="{{ $edit?->floor }}">
    </label>

    <label>Line
        <input type="text" name="line" value="{{ $edit?->line }}">
    </label>

    <label>Join date
        <input type="date" name="join_date" value="{{ substr((string) $edit?->join_date, 0, 10) }}">
    </label>

    <label>Phone
        <input type="text" name="phone" value="{{ $edit?->phone }}">
    </label>

    <label>Status
        <select name="status">
            <option value="">Select Status</option>
            @foreach ($statuses as $id => $name)
                <option value="{{ $id }}" @selected((string) $edit?->status === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
