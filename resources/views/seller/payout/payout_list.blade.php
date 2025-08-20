@extends('layouts.seller')
@section('seller-content')
    <!-- payout request list -->
    <main>
        <h1 class="title">All Payout Request List</h1>
        <ul class="breadcrumbs">
            <li><a href="{{ route('seller.dashboard') }}">Home</a></li>
            <li class="divider">/</li>
            <li><a href="#" class="active">Payout</a></li>
        </ul>

        <div class="title-btn">
            <div class="title">
                <a href="#">Payout List</a>
            </div>
            <div class="btnn">

                <a href="#" class="data-edit edit" data-id="" data-bs-toggle="modal"
                    data-bs-target="#editStatus">+Payout Request</a>

            </div>

        </div>
        <table id="example" class="display nowrap" style="width:100%">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Message</th>
                    <th>Status</th>


                </tr>
            </thead>
            <tbody>
                @foreach ($data as $key => $row)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $row->created_at }}</td>
                        <td>{{ $row->amount }}</td>
                        <td>{{ Str::limit(strip_tags($row->seller_description), 15) }}</td>
                        <td>
                            @if ($row->status == 'pending')
                                <p class="spending">{{ $row->status }}</p>
                            @elseif($row->status == 'accepted')
                                <p class="saccepted">{{ $row->status }}</p>
                            @elseif($row->status == 'cancelled')
                                <p class="scancelled">{{ $row->status }}</p>
                            @endif
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>


        <!--Edit Modal -->
        <div class="modal fade" id="editStatus" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Send Payout Request</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div id="modal_body">

                    </div>
                </div>
            </div>
        </div>


    </main>



    <script src="{{ asset('public/seller') }}/main/js/jquery.min.js"></script>

    <script>
        // order edit
        $('body').on('click', '.edit', function() {
            var url = "{{ route('seller.request.payment') }}";
            $.ajax({
                url: url,
                type: 'get',
                success: function(data) {
                    $("#modal_body").html(data);
                }
            });
        });
    </script>
@endsection
