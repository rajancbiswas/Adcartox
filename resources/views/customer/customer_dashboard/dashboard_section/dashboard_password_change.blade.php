@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
<!-- dashboard password change -->
<main>
		
	<div class="profile_setting">
		<form action="{{ route('dashboard.password.update') }}" method="post" enctype="multipart/form-data">
			@csrf

			<h6>Password Change</h6>
			<div class="form-group pb-3">
				<input
					type="password"
					class="form-control form_shadow"
					id="password"
					name="old_password"
					placeholder="Current Password"
				/>
			</div>
			<div class="form-group pb-3">
				<input
					type="password"
					class="form-control form_shadow"
					id="password"
					name="password"
					placeholder="New Password"
				/>
			</div>

			<div class="form-group pb-3">
				<input
					type="password"
					class="form-control form_shadow"
					id="password_confirmation"
					name="password_confirmation"
					placeholder="Confirm Password"
				/>
			</div>
			<button type="submit">Update Password</button>
		</form>
	</div>

</main>

@endsection