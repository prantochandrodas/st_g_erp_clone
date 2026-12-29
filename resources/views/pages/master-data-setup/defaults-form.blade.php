<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Production Defaults</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="productionDefaultForm" method="post" class="md-form" action="/Master-Data-Setup/masters-kind-defaults/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Default Cut % *
        <input type="number" name="cut_percent" value="{{ $edit?->cut_percent }}" step="any" required>
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
