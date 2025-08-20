<form action="{{ route('main_hero.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Main Hero Name</label><br />
            <input class="modal-input form_shadow" type="text" id="main_hero_name" name="main_hero_name"
                placeholder="Main Hero Name" value="{{ $data->main_hero_name }}" />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Main Hero Image</label><br />
            <input class="modal-input form_shadow" type="file" id="main_hero_image" name="main_hero_image" />
            <input type="hidden" name="old_main_hero_image" value="{{ $data->main_hero_image }}">
            <small class="instructor">This Banner image size is 900px x 400px</small>

        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1">Main Hero Link</label><br />
            <input class="modal-input form_shadow" type="text" id="main_hero_link" name="main_hero_link"
                value="{{ $data->main_hero_link }}" />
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
