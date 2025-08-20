@extends('layouts.admin')
@section('admin-content')
<!-- Brand List all -->
<link rel="stylesheet" type="text/css" href="{{asset('public/backend')}}/main/css/dropify.css">


<main>
     <h1 class="title">Brand</h1>
     <ul class="breadcrumbs">
        <li><a href="{{route('admin.dashboard')}}">Home</a></li>
        <li class="divider">/</li>
        <li><a href="#" class="active">Brand</a></li>
     </ul>

     <div class="title-btn">
      <div class="title">
         <a href="#">Brand List</a>
      </div>
      <div class="btnn">
         <a href="#" data-bs-toggle="modal" data-bs-target="#brandModal" >+Add New</a>
      </div>
     </div> 
    
     <table id="" class="display nowrap ytable responsive" style="width:100%">
        <thead>
            <tr>
                <th>SL</th>
                <th>Brand Name</th>
                <th>Brand Slug</th>
                <th>Brand Logo</th>
                <th>Front-Page</th>
                <th>Action</th>
            </tr>

        </thead>
        <tbody>
         
        </tbody>
       
    </table>
     



</main>    
<!-- Modal -->
<div class="modal fade" id="brandModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Brand</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{route('brand.store')}}" method="post" enctype="multipart/form-data" id="add-form" >
        @csrf
      <div class="modal-body">
     
      <div class="form-group pb-2">
      <label for="" class="pb-1">Brand Name</label><br />
      <input class="modal-input form_shadow" type="text" name="brand_name" placeholder="Brand Name" required/>
      </div>
      <div class="form-group pb-2">
      <label for="" class="pb-1">Brand Logo</label><br />
      <input class="modal-input form_shadow dropify" type="file"  data-height="200" id="input-file-now" name="brand_logo"/>
      <small class="instructor">This image size is 300px x 300px</small>
      </div>
   
      <div class="form-group pb-2">
      <label for="" class="pb-1">Front Page</label><br />
      <select class="modal-select form_shadow" name="front_page">
              <option value="1">Yes</option>
              <option value="0">No</option>
            </select>
      </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn bt-submit">Submit</button>
      </div>
      </form>
    </div>
  </div>
</div>
<!--Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Brand</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div id="modal_body">

      </div>
    </div>
  </div>
</div>


<script src="{{asset('public/backend')}}/main/js/jquery.min.js"></script>

<script type="text/javascript" src="{{asset('public/backend')}}/main/js/dropify.min.js"></script>

<script>
    $('.dropify').dropify({ 
      messages: {
        'default': 'Upload File',
        'replace': 'Drug',
      }

});
    
</script>

<script type="text/javascript">
   $(function brand(){
    var table=$('.ytable').DataTable({
      processing:true,
      serverSide:true,
      ajax:"{{ route('brand.index') }}",
      columns:[
              {data:'DT_RowIndex', name:'DT_RowIndex'},
              {data:'brand_name', name:'brand_name'},
              {data:'brand_slug', name:'brand_slug'},
              {data:'brand_logo', name:'brand_logo', render: function(data, type , full, meta){
					    return "<img src=\"" +data+ "\"  width=\"80\" />";}},
              {data:'front_page', name:'front_page'}, 
              {data:'action', name:'action', orderable:true, searchable:true},

      ]
    });
   });

   $('body').on('click','.edit', function(){
    let brand_id=$(this).data('id');
    $.get("brand/edit/"+brand_id, function(data){
     $("#modal_body").html(data);
    });
  });
</script>
@endsection
