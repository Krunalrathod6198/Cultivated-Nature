@include('adminnav')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.css" rel="stylesheet">

<div class="container">
    <a href="{{ route('category.create') }}" class="btn btn-primary"><i class="bi bi-plus-square-fill"></i> Add
        Category</a>


    <table class="table mt-2">
        <thead>
            <tr>
                <th scope="col">Sr No.</th>
                <th scope="col">Category Name</th>
                <th scope="col">Category Pic</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <th scope="row">{{ $loop->index + 1 }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td><img src="{{ $item->category_pic }}" height="100" width="100" alt=""> </td>
                    <td>
                        <a href="{{ route('category.edit', $item->_id) }}" class="btn btn-warning"><i class="bi bi-pencil-fill"></i> Edit</a>

                        <form onsubmit="onDelete(event)" action="{{ route('category.destroy', $item->_id) }}"
                            method="POST" class="d-inline">
                            @csrf
                            @method('delete')
                            <button class="btn btn-danger"><i class="bi bi-trash"></i> Delete</button>
                        </form>



                    </td>
                </tr>
            @endforeach
          </table>
</div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>

<script>
    function onDelete(event) {
        event.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                event.target.submit();
            }
        });
    }
</script>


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



{{ $data->links() }}
@include('adminfooter')
