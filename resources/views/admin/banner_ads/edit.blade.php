<form action="{{ route('banner_ads.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Banner Ads Name</label><br />
            <input class="modal-input form_shadow" type="text" id="ads_name" name="ads_name" placeholder="Ads Name"
                value="{{ $data->ads_name }}" />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Banner Ads Image</label><br />
            <input class="modal-input form_shadow" type="file" id="ads_image" name="ads_image" />
            <input type="hidden" name="old_ads_image" value="{{ $data->ads_image }}">
            <small class="instructor">This image size is 600px x 300px</small>
        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1">Banner Ads Link</label><br />
            <input class="modal-input form_shadow" type="text" id="ads_link" name="ads_link"
                value="{{ $data->ads_link }}" />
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
        <button type="submit" id="updateBtn" class="btn bt-submit">Submit</button>
    </div>
</form>
