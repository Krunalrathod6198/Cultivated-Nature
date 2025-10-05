@include('header')

<div class="breadcrumb-area">
    <!-- Top Breadcrumb Area -->
    <div class="top-breadcrumb-area bg-img bg-overlay d-flex align-items-center justify-content-center" style="background-image: url(img/bg-img/24.jpg);">
        <h2>Shop</h2>
    </div>
    <div class="container">
        <h1>Product</h1>
        <hr>
        <div class="row">
            @foreach ($plants as $item)
            <div class="col-3">
                <div class="card justify-content-center">
                    <img class="card-img-top" src="{{$item->product_pic}}" alt="Title" />
                    <div class="card-body">
                        <h4 class="card-title">{{$item->product_name}}</h4>
                        <h4 class="card-title">₹ {{$item->product_price}}</h4>
                        <h6 class="card-title">Discount %{{$item->product_discount}}</h6>


                      <a href="/more/{{$item->_id}}" class="btn btn-warning">Place order</a>
                       
                    </div>
                   
                </div>
                <br>
            </div>
            @endforeach
           
        </div>
    </div>
</div>


@include('footer')