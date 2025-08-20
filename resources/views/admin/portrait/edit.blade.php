<form action="{{ route('portrait.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Portrait Name</label><br />
            <input class="modal-input form_shadow" type="text" id="portrait_name" name="portrait_name"
                placeholder="Portrait Name" value="{{ $data->portrait_name }}" />
        </div>
        <input type="hidden" name="id" value="{{ $data->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Portrait Image</label><br />
            <input class="modal-input form_shadow" type="file" id="portrait_image" name="portrait_image" />
            <input type="hidden" name="old_portrait_image" value="{{ $data->portrait_image }}">
            <small class="instructor">This image size is 370px x 390px</small>

        </div>

        <div class="form-group pb-2">
            <label for="" class="pb-1">Portrait Link</label><br />
            <input class="modal-input form_shadow" type="text" id="portrait_link" name="portrait_link"
                value="{{ $data->portrait_link }}" />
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
