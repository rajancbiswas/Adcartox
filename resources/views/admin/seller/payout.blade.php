<!-- payout -->
<div class="seller_payout_info">

    <table class="table table-bordered">

        <tbody>

            <tr>
                <td>Seller Name</td>
                <td>{{ $results->shop_name ?? '' }}</td>
            </tr>
            <tr>
                <td>Current Balance</td>
                <td>{{ $results->current_balance ?? '' }}</td>
            </tr>
            <tr>
                <td>Bank Name</td>
                <td>{{ $results->bank_name ?? '' }}</td>
            </tr>
            <tr>
                <td>Branch Name</td>
                <td>{{ $results->branch_name ?? '' }}</td>
            </tr>
            <tr>
                <td>Beneficiary Name</td>
                <td>{{ $results->beneficiary_name ?? '' }}</td>
            </tr>
            <tr>
                <td>Branch Name</td>
                <td>{{ $results->branch_code ?? '' }}</td>
            </tr>
            <tr>
                <td>Swift Code</td>
                <td>{{ $results->swift_code ?? '' }}</td>
            </tr>
            <tr>
                <td>Routing Number</td>
                <td>{{ $results->routing_number ?? '' }}</td>
            </tr>
            <tr>
                <td>Mobile Banking</td>
                <td>{{ $results->mobile_banking ?? '' }}</td>
            </tr>

        </tbody>
    </table>
</div>


<form action="{{ route('seller.payout.update') }}" method="post">
    @csrf

    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Amount</label><br />
            <input class="modal-input form_shadow" type="text" value="{{ $results->amount }}" readonly />
        </div>
        <input type="hidden" name="id" value="{{ $results->id }}">

        <div class="form-group pb-2">
            <label for="" class="pb-1">Status</label><br />
            <select class="form-control form_shadow" name="status">
                <option value="pending" @if ($results->status == 'pending') selected @endif>pending</option>
                <option value="accepted" @if ($results->status == 'accepted') selected @endif>accepted</option>
                <option value="cancelled" @if ($results->status == 'cancelled') selected @endif>cancelled</option>
            </select>
        </div>


        <div class="form-group pb-2" id="paidByGroup">
            <label for="" class="pb-1">Paid by(transaction ID)</label><br />
            <input class="modal-input form_shadow" type="text" name="transaction_by"
                placeholder="Bank Transaction Id" value="{{ $results->transaction_by }}" />
        </div>
        <div class="form-group pb-2" id="descriptionGroup">
            <label for="" class="pb-1">Description</label><br />
            <textarea name="admin_description" id="" class="form-control form_shadow" cols="0" rows="5"
                placeholder="Description">{{ $results->admin_description }}</textarea>
        </div>


    </div>

    <div class="modal-footer">
        <button type="button" class="btn bt-close" data-bs-dismiss="modal">Close</button>

        <button type="submit" class="btn bt-submit">Submit</button>
    </div>

</form>


<script src="{{ asset('public/backend') }}/main/js/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Initially hide the fields on page load
        $("#paidByGroup, #descriptionGroup").hide();

        // Show/hide fields based on the selected status
        $("select[name='status']").change(function() {
            if ($(this).val() === 'accepted') {
                $("#paidByGroup, #descriptionGroup").show();
            } else {
                $("#paidByGroup, #descriptionGroup").hide();
            }
        });

        // Trigger the change event on page load to handle the initial state
        $("select[name='status']").trigger('change');
    });
</script>
