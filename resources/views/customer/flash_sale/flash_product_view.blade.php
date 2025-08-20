   <!-- Modal -->
   <!-- flash product view -->

   <div class="modal fade" id="flashModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog ">
           <div class="modal-content ">
               <button type="button" class="btn-close mclosebtn " data-bs-dismiss="modal" aria-label="Close"
                   id="fpcloseModal"></button>


               <div class="modal-body" id="quick_view_body">
                   <div class="main-img-viewer">
                       <div class="img-viewer">
                           <!-- thumbnail -->
                           <img src=" " id="fpimage" alt="">
                       </div>
                       <div class="img-click" id="fpimageArea">

                           <!-- multi image -->
                           <img src=" " id="pimages" alt="">

                       </div>
                   </div>


                   <div class="main-content-details">

                       <h6 id="fpname">Hello</h6>



                       <p class="modal-price">
                           Price: <span id="fpprice"></span> <del id="fpselling_price"></del>
                       </p>

                       <p class="modal-quantity">
                           <span id="fpavailable"></span> <span id="fpstockout"></span>
                       </p>





                       <div id="fpsizeArea">
                           <select id="fpsize" class="form_shadow mb-2" name="size">

                           </select>

                       </div>

                       <div id="fpcolorArea">
                           <select id="fpcolor" class="form_shadow mb-2" name="color">

                           </select>
                       </div>
                       <div class="qty-container">
                           <button class="qty-btn-minus" type="button">
                               <i class="fa-solid fa-minus"></i>
                           </button>
                           <input type="text" name="qty" value="1" id="fpqty" class="input-qty" />
                           <button class="qty-btn-plus" type="button">
                               <i class="fa-solid fa-plus"></i>
                           </button>
                       </div>

                       <!-- <p class="modal-total">Total Price: <span>$55.00</span></p> -->

                       <input type="hidden" id="fpproduct_id">
                       <input type="hidden" id="fpseller_id">


                       @if (Auth::guard('customer')->user())
                           <button type="submit" class="modal-cart" onclick="flashAddToCart()">Add Cart</button>
                       @else
                           <a href="{{ route('customer_login_form') }}" class="modal-cart">Add Cart</a>
                       @endif

                       <p class="short-details">Short Details: <span id="fpdescription"> </span></p>

                   </div>



               </div>
           </div>
       </div>
   </div>
