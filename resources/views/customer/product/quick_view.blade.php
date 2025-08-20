   <!-- Modal -->
   <!-- product quick view -->

   <div class="modal fade" id="example2Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog ">
           <div class="modal-content ">
               <button type="button" class="btn-close mclosebtn " data-bs-dismiss="modal" aria-label="Close"
                   id="closeModal"></button>


               <div class="modal-body" id="quick_view_body">
                   <div class="main-img-viewer">
                       <div class="img-viewer">
                           <!-- thumbnail -->
                           <img src=" " id="pimage" alt="">
                       </div>
                       <div class="img-click" id="imageArea">

                           <!-- multi image -->
                           <img src=" " id="pimages" alt="">

                       </div>
                   </div>


                   <div class="main-content-details">

                       <h6 id="pname">Hello</h6>



                       <p class="modal-price">
                           Price: <span id="pprice"></span> <del id="oldprice"></del>
                       </p>


                       <p class="modal-quantity">
                           <span id="available"></span> <span id="stockout"></span>
                       </p>





                       <div id="sizeArea">
                           <select id="size" class="form_shadow mb-2" name="size">

                           </select>

                       </div>

                       <div id="colorArea">
                           <select id="color" class="form_shadow mb-2" name="color">

                           </select>
                       </div>
                       <div class="qty-container">
                           <button class="qty-btn-minus" type="button">
                               <i class="fa-solid fa-minus"></i>
                           </button>
                           <input type="text" name="qty" value="1" id="qty" class="input-qty" />
                           <button class="qty-btn-plus" type="button">
                               <i class="fa-solid fa-plus"></i>
                           </button>
                       </div>

                       <!-- <p class="modal-total">Total Price: <span>$55.00</span></p> -->

                       <input type="hidden" id="product_id">
                       <input type="hidden" id="pseller_id">






                       @if (Auth::guard('customer')->user())
                           <button type="submit" class="modal-cart" onclick="addToCart()">Add Cart</button>
                       @else
                           <a href="{{ route('customer_login_form') }}" class="modal-cart">Add Cart</a>
                       @endif




                       <p class="short-details">Short Details: <span id="pdescription"> </span></p>

                   </div>



               </div>
           </div>
       </div>
   </div>
