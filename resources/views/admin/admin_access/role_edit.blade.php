@extends('layouts.admin')
@section('admin-content')
    <!-- admin access role edit -->

    <main>
        <h1 class="title">Pages</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Login</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Admin Role Edit</a>
            </div>
            <div class="btnn">
                <a href="{{ route('admin.role.index') }}">Admin Role View</a>
            </div>
        </div>
        <!-- Signup topic -->
        <div class="pages-body">
            <div class="pages-form-data">
                <h3>Admin Role Update</h3>

                <div class="pages">

                    <form action="{{ route('admin.role.update', $data->id) }}" method="post">
                        @csrf


                        <div class="form-group pb-2">
                            <label for="">Name</label><br />
                            <input class="form_shadow" type="text" name="name" value="{{ $data->name }}" />
                        </div>
                        <div class="form-group pb-2">
                            <label for="">Email</label><br />
                            <input class="form_shadow" type="email" name="email" value="{{ $data->email }}" />
                        </div>

                        <div class="access_item">
                            <div class="check_item1">
                                <div class="checker">
                                    <h6>Category</h6>
                                    <input type="checkbox" name="category" value="1"
                                        @if ($data->category == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Product</h6>
                                    <input type="checkbox" name="product" value="1"
                                        @if ($data->product == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Offer</h6>
                                    <input type="checkbox" name="offer" value="1"
                                        @if ($data->offer == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Order</h6>
                                    <input type="checkbox" name="orders" value="1"
                                        @if ($data->orders == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Seo</h6>
                                    <input type="checkbox" name="seo" value="1"
                                        @if ($data->orders == 1) checked @endif>
                                </div>
                            </div>

                            <div class="check_item2">
                                <div class="checker">
                                    <h6>Customer</h6>
                                    <input type="checkbox" name="customer" value="1"
                                        @if ($data->customer == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Report</h6>
                                    <input type="checkbox" name="report" value="1"
                                        @if ($data->report == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Setting</h6>
                                    <input type="checkbox" name="setting" value="1"
                                        @if ($data->setting == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Userrole</h6>
                                    <input type="checkbox" name="userrole" value="1"
                                        @if ($data->userrole == 1) checked @endif>
                                </div>
                                <div class="checker">
                                    <h6>Tickets</h6>
                                    <input type="checkbox" name="ticket" value="1"
                                        @if ($data->ticket == 1) checked @endif>
                                </div>

                            </div>
                        </div>
                        <button class="sub-btn" id="updateBtn" type="submit">Role Update</button>
                    </form>
                </div>
            </div>
        </div>






    </main>
@endsection
