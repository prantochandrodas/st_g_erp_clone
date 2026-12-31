<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} CPM &amp; Working Hour</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="cpmRateForm" method="post" class="md-form" action="/Master-Data-Setup/masters-kind-cost/{{ $edit ? 'update/' . $edit->id : 'store' }}">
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

    <label>Effective From *
        <input type="date" name="effective_from" value="{{ substr((string) $edit?->effective_from, 0, 10) }}" required>
    </label>

    <label>CPM (USD/min) *
        <input type="number" name="cpm" value="{{ $edit?->cpm }}" step="any" required>
    </label>

    <label>Regular Hours *
        <input type="number" name="regular_hours" value="{{ $edit?->regular_hours }}" step="any" required>
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
