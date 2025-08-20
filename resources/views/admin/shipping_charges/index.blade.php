@extends('layouts.admin')
@section('admin-content')
    <!-- shipping charge -->
    <main>
        <h1 class="title">Shipping Charge</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Shipping Charge</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Shipping Charge List</a>
            </div>
            <div class="btnn">
                <a href="#" data-bs-toggle="modal" data-bs-target="#shippingModal">+Add New</a>
            </div>
        </div>

        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Shipping State</th>
                    <th>Shipping Amount</th>

                    <th>Status</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($data as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->shipping_state }}</td>
                        <td>{{ $row->shipping_amount }}</td>

                        <td>
                            @if ($row->status == 1)
                                <span style="color:green;">Active</span>
                            @else
                                <span style="color:red;">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="#" class="data-edit edit" data-id="{{ $row->id }}" data-bs-toggle="modal"
                                data-bs-target="#editModal"><i class="fa-regular fa-pen-to-square"></i></a>
                            <a href="{{ route('shipping.charges.delete', $row->id) }}" class="data-delete" id="delete"><i
                                    class="fa-solid fa-trash-can"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>




    </main>
    <!-- Modal -->
    <div class="modal fade" id="shippingModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Shipping Charges</h1>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('shipping.charges.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Shipping State</label><br />
                            <input class="modal-input form_shadow" type="text" name="shipping_state"
                                placeholder="Shipping State" required />
                            <small class="instructor">Country wise State add</small>
                        </div>

                        <div class="form-group pb-2">
                            <label for="" class="pb-1">Shipping Amount</label><br />
                            <input class="modal-input form_shadow" type="text" name="shipping_amount"
                                placeholder="Shipping Amount" required />
                            <small class="instructor">Add shipping charges that will be added at time of order</small>
                        </div>


                        <div class="form-group pb-2">
                            <label for="" class="pb-1 ">Status</label><br />
                            <select class="modal-select form_shadow" name="status" id="">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Shipping Charge</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal_body">

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('public/backend') }}/main/js/dropify.min.js"></script>
    <!-- dropify -->
    <script>
        $('.dropify').dropify({
            messages: {
                'default': 'Upload File',
                'replace': 'Drug',
            }

        });
    </script>
    <!-- shipping charge edit -->
    <script type="text/javascript">
        $('body').on('click', '.edit', function() {
            let shipping_id = $(this).data('id');
            $.get("shipping-charges/edit/" + shipping_id, function(data) {
                $("#modal_body").html(data);
            });
        });
    </script>
@endsection
