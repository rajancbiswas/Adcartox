@extends('layouts.admin')
@section('admin-content')
    <!-- ticket reply -->
    <main>
        <h1 class="title">Ticket Reply</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Ticket List</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Ticket Reply</a>
            </div>
            <div class="btnn">
                <a href="#">Ticket</a>
            </div>
        </div>
        <div class="show-ticket">
            <div class="ticket-info">
                <p><span>Customer:</span>{{ $ticket->name }}</p>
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
                <form action="{{ route('admin.store.reply') }}" method="post" enctype="multipart/form-data">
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


                    <a href="{{ route('admin.close.ticket', $ticket->id) }}" class="close_ticket"> Close Ticket </a>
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
                                    {{ $ticket->name }}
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



    <script src="{{ asset('public/backend') }}/main/js/jquery-3.7.0.js"></script>



@endsection
