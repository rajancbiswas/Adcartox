<!-- payout edit -->
<div class="current-balance">
    <p class="balance">Current Balance</p>
    <p class="amount">{{ $setting->currency }}{{ number_format($data->current_balance, 2) }}</p>
</div>



<form action="{{ route('seller.withdraw.request') }}" method="post">
    @csrf
    <div class="modal-body">
        <div class="form-group pb-2">
            <label for="" class="pb-1">Amount</label><br />
            <input class="modal-input form_shadow" type="text" name="amount" placeholder="Amount" required />
        </div>
        <div class="form-group pb-2">
            <label for="" class="pb-1">Description</label><br />
            <textarea name="seller_description" id="" class="form-control form_shadow" cols="0" rows="5"
                placeholder="Description"></textarea>
        </div>
    </div>


    <div class="modal-footer">
        <button type="submit" class="btn bt-submit">Send Request</button>
    </div>

</form>
