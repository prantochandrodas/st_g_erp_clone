<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Floor</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="floorForm" method="post" class="md-form" action="/Master-Data-Setup/masters-kind-floor/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Factory *
        <select name="factory_id">
            <option value="">Select Factory</option>
            @foreach ($factories as $id => $name)
                <option value="{{ $id }}" @selected((string) $edit?->factory_id === (string) $id)>{{ $name }}</option>
            @endforeach
        </select>
    </label>

    <label>Code *
        <input type="text" name="code" value="{{ $edit?->code }}" required>
    </label>

    <label>Name *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Sort
        <input type="number" name="sort" value="{{ $edit?->sort }}" step="any">
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
