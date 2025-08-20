@extends('customer.cart.cartpay_main')
@section('cartpay-content')
    <!-- cart item list -->
    <div class="progressbar">
        <div class="progresss" id="progresss"></div>

        <div class="progress-step progress-step-active" data-title="Cart"></div>
        <div class="progress-step" data-title="Payment Process"></div>
        <div class="progress-step" data-title="Confirmation"></div>
    </div>
    <div class="form-step form-step-active">

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>

                        <th>Product</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody id="cartPage">


                </tbody>
            </table>
        </div>

        <div class="cartpage-subtotal">
            <p>Sub-Total: <span id="cartSubTotal"> </span></p>
        </div>


        <div class="btns-group">
            <a href="{{ route('cart.empty') }}" class="btn">Empty Cart</a>
            <a href="{{ route('cart.payment.process') }}" id="checkoutBtn" class="btn width-50 ml-auto">Checkout</a>
        </div>

    </div>
    <!-- for minimum 1 item add to cart -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Assuming you have a variable or function to get the cart item count
            var cartItemCount = getCartItemCount();

            // Get the "Checkout" button element
            var checkoutBtn = document.getElementById('checkoutBtn');

            // Set the initial state of the "Checkout" button based on the cart item count
            updateCheckoutButtonState();

            function updateCheckoutButtonState() {
                if (cartItemCount > 0) {
                    // Enable the button
                    checkoutBtn.classList.remove('disabled');
                } else {
                    // Disable the button
                    checkoutBtn.classList.add('disabled');
                }
            }

            // You might need to update the cart item count dynamically based on your application
            function getCartItemCount() {
                // Implement logic to get the cart item count
                // For example, you can count the number of rows in the cart table
                var cartRows = document.getElementById('cartPage').getElementsByTagName('tr');
                return cartRows.length;
            }

            // Example: Update the checkout button state when the cart item count changes
            // (you may need to hook this into your existing cart update logic)
            setInterval(function() {
                var newCartItemCount = getCartItemCount();
                if (newCartItemCount !== cartItemCount) {
                    cartItemCount = newCartItemCount;
                    updateCheckoutButtonState();
                }
            }, 1000); // Update every second (adjust as needed)
        });
    </script>
@endsection
