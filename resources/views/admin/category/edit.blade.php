<form action="{{ route('category.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Category Name</label><br />
            <input class="modal-input form_shadow" type="text" id="category_name" name="category_name"
                placeholder="Category Name" value="{{ $data->category_name }}" />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Category Logo</label><br />
            <input class="modal-input form_shadow" type="file" id="category_logo" name="category_logo" />
            <input type="hidden" name="old_category_logo" value="{{ $data->category_logo }}">
            <small class="instructor">This image size is 200px x 200px</small>

        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Category Image</label><br />
            <input class="modal-input form_shadow" type="file" id="category_image" name="category_image" />
            <input type="hidden" name="old_category_image" value="{{ $data->category_image }}">
            <small class="instructor">This image size is 370px x 390px</small>

        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1">Image Link</label><br />
            <input class="modal-input form_shadow" type="text" id="image_link" name="image_link"
                value="{{ $data->image_link }}" />
            <small class="instructor">Use related product url. Example:https://example.com/mens/details/...</small>

        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1 ">Status</label><br />
            <select class="modal-select form_shadow" name="status">
                <option value="1" @if ($data->status == 1) selected @endif>Active</option>
                <option value="0" @if ($data->status == 0) selected @endif>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Submit</button>
    </div>
</form>
