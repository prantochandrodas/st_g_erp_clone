<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Order Process</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="orderProcessForm" method="post" class="md-form" action="/System-Settings/order-process/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Process No *
        <input type="text" name="process_no" value="{{ $edit?->process_no }}" required>
    </label>

    <label>Process Name *
        <input type="text" name="process_name" value="{{ $edit?->process_name }}" required>
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
