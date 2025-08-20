   <!-- Modal -->

   <!-- compare product view -->
   <div class="modal fade" id="example3Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog ">
           <div class="modal-content ">
               <button type="button" class="btn-close mclosebtn " data-bs-dismiss="modal" aria-label="Close"
                   id="ccloseModal"></button>


               <div class="modal-body" id="quick_view_body">
                   <div class="main-img-viewer">
                       <div class="img-viewer">
                           <!-- thumbnail -->
                           <img src=" " id="cimage" alt="">
                       </div>
                       <div class="img-click" id="cimageArea">

                           <!-- multi image -->
                           <img src=" " id="pimages" alt="">

                       </div>
                   </div>


                   <div class="main-content-details">

                       <h6 id="cname"> </h6>



                       <p class="modal-price">
                           Price: <span id="cprice"></span> <del id="woldprice"></del>
                       </p>


                       <p class="modal-quantity">
                           <span id="cavailable"></span> <span id="cstockout"></span>
                       </p>





                       <div id="csizeArea">
                           <select id="csize" class="form_shadow mb-2" name="size">

                           </select>

                       </div>

                       <div id="ccolorArea">
                           <select id="ccolor" class="form_shadow mb-2" name="color">

                           </select>
                       </div>
                       <div class="qty-container">
                           <button class="qty-btn-minus" type="button">
                               <i class="fa-solid fa-minus"></i>
                           </button>
                           <input type="text" name="qty" value="1" id="cqty" class="input-qty" />
                           <button class="qty-btn-plus" type="button">
                               <i class="fa-solid fa-plus"></i>
                           </button>
                       </div>

                       <!-- <p class="modal-total">Total Price: <span>$55.00</span></p> -->

                       <input type="hidden" id="cproduct_id">
                       <input type="hidden" id="cseller_id">

                       @if (Auth::guard('customer')->user())
                           <button type="submit" class="modal-cart" onclick="CompareAddToCart()">Add Cart</button>
                       @else
                           <a href="{{ route('customer_login_form') }}" class="modal-cart">Add Cart</a>
                       @endif



                       <p class="short-details">Short Details: <span id="cdescription"> </span></p>

                   </div>



               </div>
           </div>
       </div>
   </div>
