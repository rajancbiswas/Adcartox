@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
    <!-- customer ticket reply -->
    <main>
        <h6 class="ticket-title">Ticket Reply</h6>

        <div class="show-ticket">

            <div class="ticket-info">
                <p><span>Subject:</span>{{ $ticket->subject }}</p>
                <p><span>Service:</span>{{ $ticket->service }}</p>
                <p><span>Priority:</span>{{ $ticket->priority }}</p>
                <p><span>Message:</span>{{ $ticket->message }}</p>
            </div>
            <div class="ticket-img">
                <a href="{{ asset($ticket->image) }}" target="_blank"><img src="{{ asset($ticket->image) }}"></a>
            </div>
        </div>

        <div class="reply-store">
            <div class="reply-send">
                <form action="{{ route('reply.ticket') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <h6>Ticket</h6>
                    <div class="form-group pb-2">
                        <label for="">Message</label>
                        <textarea class="form-control form_shadow" name="message" required=""></textarea>
                        <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                    </div>
                    <div class="form-group pb-2">
                        <label for="">Message</label>
                        <input type="file" class="form-control form_shadow" name="image">
                    </div>
                    <button type="submit" class="ticket-btn">Reply Message</button>


                </form>
            </div>
            @php
                $replies = DB::table('replies')
                    ->where('ticket_id', $ticket->id)
                    ->orderBy('id', 'DESC')
                    ->get();
            @endphp


            <div class="all-reply">
                <h6>All Reply</h6>
                @isset($replies)
                    @foreach ($replies as $row)
                        <div class="card mt-1 @if ($row->customer_id == 0) ml-4 @endif">
                            <div class="card-header @if ($row->customer_id == 0) bg-info @else bg-danger @endif ">
                                <i class="fa fa-user"></i>
                                @if ($row->customer_id == 0)
                                    Admin
                                @else
                                    {{ Auth::guard('customer')->user()->name }}
                                @endif
                            </div>
                            <div class="card-body">
                                <blockquote class="blockquote mb-0">
                                    <p>{{ $row->message }}</p>
                                    @if ($row->image)
                                        <a href="{{ asset($row->image) }}" target="_blank">
                                            <img src="{{ asset($row->image) }}">
                                        </a>
                                    @else
                                    @endif

                                    <footer class="blockquote-footer">{{ date('d F Y', strtotime($row->reply_date)) }}</footer>
                                </blockquote>
                            </div>
                        </div>
                    @endforeach
                @endisset

            </div>


        </div>



    </main>






@endsection
