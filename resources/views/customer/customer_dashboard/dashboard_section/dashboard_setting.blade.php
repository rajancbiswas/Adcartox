@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
<!-- dashboard customer setting -->
<main>
		
<div class="profile_setting">
						<form action="{{ route('dashboard.setting.update') }}" method="post" enctype="multipart/form-data">
                         @csrf
							<div class="profile-pic-div">
								
								@if (file_exists(Auth::guard('customer')->user()->avatar))
								<img src="{{asset(Auth::guard('customer')->user()->avatar)}}" alt="" id="photo">
								@else
								<img class="" src="{{ asset('public/customer/image/user_pic/profile.png') }}" id="photo" alt="">
								@endif



								<input type="file" id="file" name="avatar" />
								<label for="file" id="uploadBtn">Choose Photo</label>
                                <input type="hidden" name="old_avatar" value="{{ $data->avatar }}">

							</div>

							<div class="form-group py-3">
								<input
									type="text"
									class="form-control form_shadow"
									placeholder="Name"
									id="name"
                                    name="name"
                                    value="{{$data->name}}"
								/>
							</div>

							<div class="form-group pb-3">
								<input
									type="tel"
									class="form-control form_shadow"
									id="phone"
                                    name="phone"
									placeholder="Phone"
                                    value="{{$data->phone}}"
								/>
							</div>

                            <div class="form-group pb-3">
								<input
									type="email"
									class="form-control form_shadow"
									id="email"
                                    name="email"
									placeholder="Email"
                                    value="{{$data->email}}"
								/>
							</div>

							<div class="form-group pb-3">
								<input
									type="text"
									class="form-control form_shadow"
									id="address"
                                    name="address"
									placeholder="Address"
                                    value="{{$data->address}}"
								/>
							</div>

							<div class="form-group pb-3">
								<input
									type="text"
									class="form-control form_shadow"
									id="city"
                                    name="city"
									placeholder="City"
                                    value="{{$data->city}}"
								/>
							</div>

							

							<div class="form-group pb-3">
								<input
									type="text"
									class="form-control form_shadow"
									id="state"
                                    name="state"
									placeholder="State"
                                    value="{{$data->state}}"
								/>
							</div>
							<div class="form-group pb-3">
								<input
									type="text"
									class="form-control form_shadow"
									id="country"
                                    name="country"
									placeholder="Country"
                                    value="{{$data->country}}"
								/>
							</div>
							<button type="submit">Update Profile</button>
						</form>
					</div>

</main>

@endsection