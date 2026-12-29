<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Company / Factory</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="factoryForm" method="post" class="md-form"
    action="{{ $edit ? route('master-data-setup.masters-kind-factory.update', $edit->id) : route('master-data-setup.masters-kind-factory.store') }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Code *
        <input type="text" name="code" value="{{ $edit?->code }}" required>
    </label>

    <label>Name *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Company No
        <input type="text" name="company_no" value="{{ $edit?->company_no }}">
    </label>

    <label>Day starts
        <input type="text" name="day_start" value="{{ $edit?->day_start }}" maxlength="10">
    </label>

    <label>Lunch break
        <input type="text" name="lunch_break" value="{{ $edit?->lunch_break }}">
    </label>

    <label>Active
        <select name="is_active">
            <option value="1" @selected($edit === null || (bool) $edit->is_active)>Yes</option>
            <option value="0" @selected($edit !== null && ! (bool) $edit->is_active)>No</option>
        </select>
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
