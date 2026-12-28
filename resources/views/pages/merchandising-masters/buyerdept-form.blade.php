<div class="md-dialog-head">
    <h5>{{ $edit ? 'Edit' : 'Add' }} Buyer Department</h5>
    <button type="button" class="close-modal" aria-label="Close">&times;</button>
</div>
<form id="buyerDeptForm" method="post" class="md-form"
    action="/Merchandising-Masters/masters-kind-buyerdept/{{ $edit ? 'update/' . $edit->id : 'store' }}">
    @csrf
    @if ($edit)
        @method('PUT')
    @endif

    <label>Buyer
        <select name="pbuyer_id">
            <option value="">Select Buyer</option>
            @foreach ($pbuyers as $id => $name)
                <option value="{{ $id }}" @selected($edit?->pbuyer_id == $id)>{{ $name }}</option>
            @endforeach
        </select>
    </label>

    <label>Dept No *
        <input type="text" name="no" value="{{ $edit?->no }}" required>
    </label>

    <label>Buyer Dept. *
        <input type="text" name="name" value="{{ $edit?->name }}" required>
    </label>

    <label>Dept. Code
        <input type="text" name="dept_code" value="{{ $edit?->dept_code }}">
    </label>

    <label>A/C Holder
        <select name="acc_holder_id">
            <option value="">Select A/C Holder</option>
            @foreach ($accHolders as $id => $name)
                <option value="{{ $id }}" @selected($edit?->acc_holder_id == $id)>{{ $name }}</option>
            @endforeach
        </select>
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
