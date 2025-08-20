   <!-- Modal -->
   <!-- Campaign for Product view -->

   <div class="modal fade" id="campaignOneModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog ">
           <div class="modal-content ">
               <button type="button" class="btn-close mclosebtn " data-bs-dismiss="modal" aria-label="Close"
                   id="c2closeModal"></button>


               <div class="modal-body" id="quick_view_body">
                   <div class="main-img-viewer">
                       <div class="img-viewer">
                           <!-- thumbnail -->
                           <img src=" " id="c2image" alt="">
                       </div>
                       <div class="img-click" id="c2imageArea">

                           <!-- multi image -->
                           <img src=" " id="pimages" alt="">

                       </div>
                   </div>


                   <div class="main-content-details">

                       <h6 id="c2name">Hello</h6>



                       <p class="modal-price">
                           Price: <span id="c2price"></span> <del id="c2selling_price"></del>
                       </p>

                       <p class="modal-quantity">
                           <span id="c2available"></span> <span id="c2stockout"></span>
                       </p>





                       <div id="c2sizeArea">
                           <select id="c2size" class="form_shadow mb-2" name="size">

                           </select>

                       </div>

                       <div id="c2colorArea">
                           <select id="c2color" class="form_shadow mb-2" name="color">

                           </select>
                       </div>
                       <div class="qty-container">
                           <button class="qty-btn-minus" type="button">
                               <i class="fa-solid fa-minus"></i>
                           </button>
                           <input type="text" name="qty" value="1" id="c2qty" class="input-qty" />
                           <button class="qty-btn-plus" type="button">
                               <i class="fa-solid fa-plus"></i>
                           </button>
                       </div>

                       <!-- <p class="modal-total">Total Price: <span>$55.00</span></p> -->

                       <input type="hidden" id="c2product_id">
                       <input type="hidden" id="c3seller_id">


                       @if (Auth::guard('customer')->user())
                           <button type="submit" class="modal-cart" onclick="camp2AddToCart()">Add Cart</button>
                       @else
                           <a href="{{ route('customer_login_form') }}" class="modal-cart">Add Cart</a>
                       @endif

                       <p class="short-details">Short Details: <span id="c2description"> </span></p>

                   </div>



               </div>
           </div>
       </div>
   </div>
