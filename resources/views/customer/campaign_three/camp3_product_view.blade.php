   <!-- Modal -->
   <!-- Campaign for Product view -->

   <div class="modal fade" id="campaignOneModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog ">
           <div class="modal-content ">
               <button type="button" class="btn-close mclosebtn " data-bs-dismiss="modal" aria-label="Close"
                   id="c3closeModal"></button>


               <div class="modal-body" id="quick_view_body">
                   <div class="main-img-viewer">
                       <div class="img-viewer">
                           <!-- thumbnail -->
                           <img src=" " id="c3image" alt="">
                       </div>
                       <div class="img-click" id="c3imageArea">

                           <!-- multi image -->
                           <img src=" " id="pimages" alt="">

                       </div>
                   </div>


                   <div class="main-content-details">

                       <h6 id="c3name">Hello</h6>



                       <p class="modal-price">
                           Price: <span id="c3price"></span> <del id="c3selling_price"></del>
                       </p>

                       <p class="modal-quantity">
                           <span id="c3available"></span> <span id="c3stockout"></span>
                       </p>





                       <div id="c3sizeArea">
                           <select id="c3size" class="form_shadow mb-2" name="size">

                           </select>

                       </div>

                       <div id="c3colorArea">
                           <select id="c3color" class="form_shadow mb-2" name="color">

                           </select>
                       </div>
                       <div class="qty-container">
                           <button class="qty-btn-minus" type="button">
                               <i class="fa-solid fa-minus"></i>
                           </button>
                           <input type="text" name="qty" value="1" id="c3qty" class="input-qty" />
                           <button class="qty-btn-plus" type="button">
                               <i class="fa-solid fa-plus"></i>
                           </button>
                       </div>

                       <!-- <p class="modal-total">Total Price: <span>$55.00</span></p> -->

                       <input type="hidden" id="c3product_id">
                       <input type="hidden" id="c3seller_id">

                       @if (Auth::guard('customer')->user())
                           <button type="submit" class="modal-cart" onclick="camp3AddToCart()">Add Cart</button>
                       @else
                           <a href="{{ route('customer_login_form') }}" class="modal-cart">Add Cart</a>
                       @endif

                       <p class="short-details">Short Details: <span id="c3description"> </span></p>

                   </div>



               </div>
           </div>
       </div>
   </div>
