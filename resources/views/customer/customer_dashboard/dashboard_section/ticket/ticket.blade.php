@extends('customer.customer_dashboard.dashboard_main')
@section('customer-dashboard-content')
    <!-- all ticket -->
    <main>

        <div class="ticket-list">
            <h6>All Tickets</h6>
            <a href="{{ route('new.ticket') }}" class="btn btn-sm btn-danger" style="float:right;">New Ticket</a>
        </div>
        <div class="table-responsive">
            <table class="table border">
                <thead>
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Service</th>
                        <th scope="col">Subject</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="width:100px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ticket as $row)
                        <tr>
                            <th scope="row">{{ date('d F, Y', strtotime($row->date)) }}</th>
                            <td>{{ $row->service }}</td>
                            <td>{{ $row->subject }}</td>
                            <td>
                                @if ($row->status == 0)
                                    <span class="data-view-status">Pending</span>
                                @elseif($row->status == 1)
                                    <span class="data-view-status">Replied</span>
                                @elseif($row->status == 2)
                                    <span class="data-view-status">Closed</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('show.ticket', $row->id) }}" class="data-view"><i
                                        class="fa-regular fa-eye"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>



    </main>
@endsection
