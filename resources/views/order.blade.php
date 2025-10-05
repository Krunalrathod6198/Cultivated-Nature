@include('adminnav')

<div class="container">
    <div class="table-responsive">
        <table class="table table-primary">
            <thead>
                <tr>
                    <th scope="col">Sr No</th>
                    <th scope="col">Username</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Picture</th>
                    <th scope="col">Date & time</th>
                    <th scope="col">Total Amount</th>
                </tr>
            </thead>
    <tbody>
        @foreach ($data as $item)
            <tr>
                <td>{{$loop->index+1}}</td>
                <td>{{$item->username}}</td>
                <td>{{$item->pname}}</td>
                <td><img src="{{$item->ppic}}" style="height: 80px"></td>
                <td>{{$item->date}}</td>
                <td>₹ {{$item->total}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
    </div>
</div>

@include('adminfooter')