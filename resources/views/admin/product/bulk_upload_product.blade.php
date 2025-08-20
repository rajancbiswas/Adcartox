@extends('layouts.admin')
@section('admin-content')
    <link rel="stylesheet" type="text/css" href="{{ asset('public/backend') }}/main/css/dropify.css">
    <!-- bulk product import and export -->
    <main>
        <form action="{{ route('bulk.product.import') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="product-bulk">
                <div class="bulk-upload">
                    <h3 class="product-head">Bulk Upload Product</h3>
                    <small class="instructor">Demo Import file formater File->Import-File->Products.csv</small>

                    <input type="file" class="dropify border-white" name="file">
                    <small class="instructor">Upload file format: xlsx, csv, xls</small>

                    <input type="submit" class="bulk-submit" value="Import Data">

                </div>






                <div class="bulk-down">
                    <h3 class="product-head">Bulk Product Export</h3>

                    <a href="{{ route('bulk.product.export') }}" class="export-data">Export Data <i
                            class="fa-solid fa-download"></i></a>
                </div>
            </div>
        </form>




    </main>
    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>

    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'Upload',
                'replace': 'Drug',
            }
        });
    </script>
@endsection
