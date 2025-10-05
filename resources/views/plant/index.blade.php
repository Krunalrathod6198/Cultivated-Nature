@include('adminnav')

<a href="{{route('plant.create')}}" class="btn btn-dark"><i class="bi bi-plus-square-fill"></i>  Add Plant</a>
<br>
<br>

<div class="table-responsive">
    <table class="table table-primary">
        <thead>
            <tr>
                <th scope="col">SR NO.</th>
                <th scope="col">NAME</th>
                <th scope="col">IMAGE</th>
                <th scope="col">Category</th>
                <th scope="col">PRICE</th>
                <th scope="col">ACTION</th>

            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)        
            
            <tr class="">
                <td scope="row">{{ $loop->index + 1 }}</td>
                <td>{{$item->product_name}}</td>
                <td><img src="{{ $item->product_pic }}" height="100" width="100" alt="">    </td>
                <td>{{$item->category}}</td>
                <td>₹{{$item->product_price}}</td>
                <td>
                    <a href="{{route('plant.show',$item->_id)}}" class="btn btn-dark"><i class="bi bi-eye-fill"></i>  Show</a>
                    <a href="{{route('plant.edit',$item->_id)}}" class="btn btn-info"><i class="bi bi-pencil-square"></i>  Edit</a>

                    <form class="d-inline" action="{{route('plant.destroy', $item->_id)}}" method="POST">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash3-fill"></i>  Delete</button>
                    </form>

                </td>


            </tr>
            @endforeach
        </tbody>
    </table>
</div>


@if (Session::get('success'))
    <div class="alert alert-secondary" role="alert">
        {{ Session::get('success') }}
    </div>


    <script>
        Swal.fire({
            position: "top-end",
            icon: "success",
            title: "{{ Session::get('success') }}",
            showConfirmButton: false,
            timer: 1500
        });
    </script>
@endif


@include('adminfooter')
