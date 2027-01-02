<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Color</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="colorForm" method="post" class="md-form" action="/System-Settings/color/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Name *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Color Code *
        <input type="text" name="code" id="colorCode" value="{{ $edit?->code }}" placeholder="#FF0000" maxlength="50" required>
    </label>

    <label>Pick Color
        <input type="color" id="colorPicker" value="{{ preg_match('/^#[0-9a-f]{6}$/i', $edit?->code ?? '') ? $edit->code : '#000000' }}" style="width:60px;height:36px;padding:2px">
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
