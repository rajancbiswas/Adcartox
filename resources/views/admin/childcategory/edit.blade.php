<form action="{{ route('childcategory.update') }}" method="post" id="add-form">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Category/Subcategory</label><br />
            <select class="modal-select form_shadow" name="subcategory_id" required>
                @foreach ($category as $row)
                    <option disabled="" style="color:red">{{ $row->category_name }}</option>
                    @php
                        $subcat = DB::table('subcategories')
                            ->where('category_id', $row->id)
                            ->get();
                    @endphp
                    @foreach ($subcat as $row)
                        <option value="{{ $row->id }}" @if ($row->id == $data->subcategory_id) selected @endif>
                            ---{{ $row->subcategory_name }}</option>
                    @endforeach
                @endforeach
            </select>
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Childcategory Name</label><br />
            <input class="modal-input form_shadow" type="text" name="childcategory_name"
                value="{{ $data->childcategory_name }}" placeholder="Childcategory Name" required />
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Submit</button>
    </div>
</form>
