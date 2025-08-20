<form action="{{ route('subcategory.update') }}" method="post">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Category Name</label><br />
            <select class="modal-select form_shadow" name="category_id" id="" required>
                @foreach ($category as $row)
                    <option value="{{ $row->id }}" @if ($row->id == $data->category_id) selected="" @endif>
                        {{ $row->category_name }}</option>
                @endforeach
            </select>
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Subcategory Name</label><br />
            <input class="modal-input form_shadow" type="text" name="subcategory_name"
                value="{{ $data->subcategory_name }}" required />

        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Update</button>
    </div>
</form>
