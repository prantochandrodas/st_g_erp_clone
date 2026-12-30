<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Item Category</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="itemCategoryForm" method="post" class="md-form" action="/System-Settings/item-category/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Name *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Description
        <input type="text" name="description" value="{{ $edit?->description }}">
    </label>

    <p id="formMsg" role="alert" class="md-form-error" hidden></p>

    <div class="md-form-actions">
        <button type="submit" data-no-busy="1">{{ $edit ? 'Save changes' : 'Add' }}</button>
        <button type="button" class="close-modal md-cancel">Cancel</button>
    </div>
</form>
