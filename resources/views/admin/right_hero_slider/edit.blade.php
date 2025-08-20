<form action="{{ route('right_hero_slider.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Right Hero Name</label><br />
            <input class="modal-input form_shadow" type="text" id="right_hero_name" name="right_hero_name"
                placeholder="Right Hero Name" value="{{ $data->right_hero_name }}" />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Right Hero Image</label><br />
            <input class="modal-input form_shadow" type="file" id="right_hero_image" name="right_hero_image" />
            <input type="hidden" name="old_right_hero_image" value="{{ $data->right_hero_image }}">
            <small class="instructor">This Banner image size is 400px x 200px</small>

        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1">Right Hero Link</label><br />
            <input class="modal-input form_shadow" type="text" id="right_hero_link" name="right_hero_link"
                value="{{ $data->right_hero_link }}" />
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
        <button type="submit" class="btn bt-submit" id="updateBtn">Submit</button>
    </div>
</form>
