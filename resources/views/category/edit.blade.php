@include('adminnav')
<div class="container">
    <form action="{{route('category.update',$category->_id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('put')


        <div class="mb-3">
            <label for="" class="form-label">Category Name</label>
            <input
                type="text" value="{{$category->category_name}}" class="form-control" name="category_name" id="" aria-describedby="helpId" placeholder=""/>
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <span class="text-danger">
            @error('category_name')
                {{$message}}
            @enderror
        </span>

        <div class="mb-3">
            <label for="" class="form-label">Category Pics</label>
            <input
                type="file" class="form-control" name="category_pic" id="" aria-describedby="helpId" placeholder=""/>
            <small id="helpId" class="form-text text-muted">Help text</small>
        </div>
        <span class="text-danger">
            @error('category_pic')
                {{$message}}
            @enderror
        </span>

        <button class="btn btn-dark">Update Record!!</button>
    </form>
</div>


@include('adminfooter')