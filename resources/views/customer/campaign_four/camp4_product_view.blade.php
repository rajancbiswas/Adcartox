   <!-- Modal -->
   <!-- Campaign for Product view -->

   <div class="modal fade" id="campaignOneModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog ">
           <div class="modal-content ">
               <button type="button" class="btn-close mclosebtn " data-bs-dismiss="modal" aria-label="Close"
                   id="c4closeModal"></button>


               <div class="modal-body" id="quick_view_body">
                   <div class="main-img-viewer">
                       <div class="img-viewer">
                           <!-- thumbnail -->
                           <img src=" " id="c4image" alt="">
                       </div>
                       <div class="img-click" id="c4imageArea">

                           <!-- multi image -->
                           <img src=" " id="pimages" alt="">

                       </div>
                   </div>


                   <div class="main-content-details">

                       <h6 id="c4name">Hello</h6>



                       <p class="modal-price">
                           Price: <span id="c4price"></span> <del id="c4selling_price"></del>
                       </p>

                       <p class="modal-quantity">
                           <span id="c4available"></span> <span id="c4stockout"></span>
                       </p>





                       <div id="c4sizeArea">
                           <select id="c4size" class="form_shadow mb-2" name="size">

                           </select>

                       </div>

                       <div id="c4colorArea">
                           <select id="c4color" class="form_shadow mb-2" name="color">

                           </select>
                       </div>
                       <div class="qty-container">
                           <button class="qty-btn-minus" type="button">
                               <i class="fa-solid fa-minus"></i>
                           </button>
                           <input type="text" name="qty" value="1" id="c4qty" class="input-qty" />
                           <button class="qty-btn-plus" type="button">
                               <i class="fa-solid fa-plus"></i>
                           </button>
                       </div>

                       <!-- <p class="modal-total">Total Price: <span>$55.00</span></p> -->

                       <input type="hidden" id="c4product_id">
                       <input type="hidden" id="c4seller_id">


                       @if (Auth::guard('customer')->user())
                           <button type="submit" class="modal-cart" onclick="camp4AddToCart()">Add Cart</button>
                       @else
                           <a href="{{ route('customer_login_form') }}" class="modal-cart">Add Cart</a>
                       @endif

                       <p class="short-details">Short Details: <span id="c4description"> </span></p>

                   </div>



               </div>
           </div>
       </div>
   </div>
