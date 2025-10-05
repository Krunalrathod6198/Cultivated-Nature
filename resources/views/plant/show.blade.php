@include('adminnav')
<div class="container">
    <div class="card">
        <img class="card-img-top" src="{{$plant->product_pic}}" alt="Title" />
        <div class="card-body">
            <h4 class="card-title">{{$plant->category}}</h4>
            <p class="card-text">{{$plant->product_name}}</p>
            <p class="card-text">{{$plant->product_desc}}</p>
            <p class="card-text">{{$plant->product_price}}</p>
            <p class="card-text">{{$plant->care_tips}}</p>
            <p class="card-text">{{$plant->product_discount}}</p>
            <a href="/plant"></a>

        </div>
    </div>
    
</div>
@include('adminfooter')

