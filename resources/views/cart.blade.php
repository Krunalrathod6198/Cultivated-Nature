@include('header')

<div class="breadcrumb-area">
    <!-- Top Breadcrumb Area -->
    <div class="top-breadcrumb-area bg-img bg-overlay d-flex align-items-center justify-content-center"
        style="background-image: url(img/bg-img/24.jpg);">
        <h2>Cart</h2>
    </div>

    <div class="cart-area section-padding-0-100 clearfix m-4">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="cart-table clearfix">
                        <table class="table table-responsive">
                            <thead>
                                <tr>
                                    <th>Products</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>TOTAL</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($data) > 0)


                                    @foreach ($data as $item)
                                        <tr>
                                            <td class="cart_product_img">
                                                <a href="#"><img src="{{ $item->ppic }}" alt="Product"></a>
                                                <h5>{{ $item->pname }}</h5>
                                            </td>
                                            <td class="qty">
                                                <div class="quantity">
                                                    <a href="/minus/{{ $item->_id }}"><span class="qty-minus"><i
                                                                class="fa fa-minus" aria-hidden="true"></i></span></a>
                                                    <input type="number" value="{{ $item->qty }}" class="qty-text"
                                                        id="qty" step="1" min="1" max="99"
                                                        name="quantity" value="1">
                                                    <a href="/plus/{{ $item->_id }}"> <span class="qty-plus"><i
                                                                class="fa fa-plus" aria-hidden="true"></i></span></a>
                                                </div>
                                            </td>
                                            <td class="price"><span>₹{{ $item->price }}</span></td>
                                            <td class="total_price"><span>₹{{ $item->total }}</span></td>
                                            <td class="action"><a href="/remove/{{ $item->_id }}"><i
                                                        class="icon_close"></i></a></td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="5">Cart empty</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="row">

                <!-- Coupon Discount -->
                <div class="col-12 col-lg-6">
                    <div class="coupon-discount mt-70">
                        <h5>Alert Read It</h5><i class="bi bi-exclamation-triangle-fill"></i>
                        <p>**Important Notice:**</p>

                          <p>  Please be aware that our company does not accept returns or replacements for products.
                            Additionally, we offer cash on delivery as a payment option. Thank you for your
                            understanding.</p>
                       
                    </div>
                </div>

                <!-- Cart Totals -->
                <div class="col-12 col-lg-6">
                    <div class="cart-totals-area mt-70">
                        <h5 class="title--">Cart Total</h5>
                        <div class="subtotal d-flex justify-content-between">
                            <h5>Subtotal</h5>
                            <h5>₹{{ $total }}</h5>
                        </div>
                       
                        <div class="total d-flex justify-content-between">
                            <h5>Total</h5>
                            <h5>₹{{ $total }}</h5>
                        </div>
                        <div class="checkout-btn">

                            <a href="/confirm" class="btn alazea-btn w-100" onclick="order()">PROCEED TO CHECKOUT</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
         function order()
         {
            
            alert("Order succefully ordered.");

         }
         

    </script>




    @include('footer')
