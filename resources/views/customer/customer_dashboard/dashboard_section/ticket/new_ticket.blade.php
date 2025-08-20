@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
    <!-- customer ticket -->
    <main>
        <div class="ticket">
            <div class="ticket-section">
                <form action="{{ route('store.ticket') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <h6>Ticket</h6>
                    <div class="form-group pb-2">
                        <label for="">Subject</label>
                        <input type="text" class="form-control form_shadow" name="subject" placeholder="Subject"
                            required="" />
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Priority</label>
                        <select class="form-control form_shadow" name="priority">
                            <option value="Low">Low</option>
                            <option value="Medium">Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Service</label>
                        <select class="form-control form_shadow" name="service">
                            <option value="Technical">Technical</option>
                            <option value="Payment">Payment</option>
                            <option value="Affiliate">Affiliate</option>
                            <option value="Return">Return</option>
                            <option value="Refund">Refund</option>
                        </select>
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Message</label>
                        <textarea class="form-control form_shadow" name="message" required=""></textarea>
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Message</label>
                        <input type="file" class="form-control form_shadow" name="image">
                        <small class="instructor">Only screenshot will be send if you need</small>
                    </div>



                    <button type="submit" class="ticket-btn">Submit Ticket</button>
                </form>
            </div>
        </div>


    </main>
@endsection
