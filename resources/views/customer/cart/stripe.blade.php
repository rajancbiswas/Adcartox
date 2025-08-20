@extends('customer.cart.cartpay_main')
@section('cartpay-content')

<!-- stripe -->
<style>
  
.StripeElement {
  box-sizing: border-box;
  height: 40px;
  padding: 10px 12px;
  border: 1px solid transparent;
  border-radius: 4px;
  background-color: white;
  box-shadow: 0 1px 3px 0 #e6ebf1;
  -webkit-transition: box-shadow 150ms ease;
  transition: box-shadow 150ms ease;
}
.StripeElement--focus {
  box-shadow: 0 1px 3px 0 #cfd7df;
}
.StripeElement--invalid {
  border-color: #fa755a;
}
.StripeElement--webkit-autofill {
  background-color: #fefde5 !important;}

  .stripe-box{
    width:60%;
    
  }

.stripe-card-box{
  margin:auto;
  display:flex;
  justify-content:space-between;
  width: 80%;
  padding:30px;
  border: 1px solid #ddd;
}
.stripe-amount{
  width:20%;
}
.stripe-amount p{
  font-weight:600;
}

</style>
<div class="stripe-card-box">


<div class="stripe-amount">
  <p>Subtotal: <span>{{$setting->currency}}{{ $order['subtotal'] }}</span></p>
  <p>Total Payment: <span>{{$setting->currency}}{{ $order['total'] }}</span></p>
</div>


<div class="stripe-box">
<form action="{{route('stripe.order')}}" method="post" id="payment-form">
    @csrf
<div class="form-row">
    <label for="card-element">
    Credit or debit card
    </label>
        
    <div id="card-element">
    <!-- A Stripe Element will be inserted here. -->
    </div>
    <!-- Used to display form errors. -->
    <div id="card-errors" role="alert"></div>
</div>
<br>
<button class="btn btn-primary">Submit Payment</button>
</form>
</div>
</div>


 

<!-- stripe -->
<script src="https://js.stripe.com/v3/"></script>

<script type="text/javascript">
    // Create a Stripe client.
var stripe = Stripe('{{$payment_gate->stripe_publisher_key}}');
var elements = stripe.elements();
var style = {
  base: {
    color: '#32325d',
    fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
    fontSmoothing: 'antialiased',
    fontSize: '16px',
    '::placeholder': {
      color: '#aab7c4'
    }
  },
  invalid: {
    color: '#fa755a',
    iconColor: '#fa755a'
  }
};
var card = elements.create('card', {style: style});

card.mount('#card-element');
card.on('change', function(event) {
  var displayError = document.getElementById('card-errors');
  if (event.error) {
    displayError.textContent = event.error.message;
  } else {
    displayError.textContent = '';
  }
});
// Handle form submission.
var form = document.getElementById('payment-form');
form.addEventListener('submit', function(event) {
  event.preventDefault();
  stripe.createToken(card).then(function(result) {
    if (result.error) {
      // Inform the user if there was an error.
      var errorElement = document.getElementById('card-errors');
      errorElement.textContent = result.error.message;
    } else {
      stripeTokenHandler(result.token);
    }
  });
});
// Submit the form with the token ID.
function stripeTokenHandler(token) {
  var form = document.getElementById('payment-form');
  var hiddenInput = document.createElement('input');
  hiddenInput.setAttribute('type', 'hidden');
  hiddenInput.setAttribute('name', 'stripeToken');
  hiddenInput.setAttribute('value', token.id);
  form.appendChild(hiddenInput);
  form.submit();
}
</script>

@endsection
















