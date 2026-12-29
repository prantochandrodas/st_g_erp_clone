<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Sewing Line</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="lineForm" method="post" class="md-form" action="/Master-Data-Setup/masters-kind-line/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Floor *
        <select name="floor_id">
            <option value="">Select Floor</option>
            @foreach ($floors as $id => $name)
                <option value="{{ $id }}" @selected((string) $edit?->floor_id === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
    </label>

    <label>Line Code *
        <input type="text" name="code" value="{{ $edit?->code }}" required>
    </label>

    <label>Name
        <input type="text" name="name" value="{{ $edit?->name }}">
    </label>

    <label>Type
        <select name="type">
            <option value="">Select Type</option>
            @foreach ($types as $id => $name)
                <option value="{{ $id }}" @selected((string) $edit?->type === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
    </label>

    <label>Report Sheet
        <input type="text" name="report_sheet" value="{{ $edit?->report_sheet }}">
    </label>

    <label>Production Manager
        <select name="production_manager_id">
            <option value="">Select Production Manager</option>
            @foreach ($productionManagers as $id => $name)
                <option value="{{ $id }}" @selected((string) $edit?->production_manager_id === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
    </label>

    <label>Sort
        <input type="number" name="sort" value="{{ $edit?->sort }}" step="any">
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
