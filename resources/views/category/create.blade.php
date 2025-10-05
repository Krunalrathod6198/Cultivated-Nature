@include('adminnav')
<div class="container">
    <form action="{{route('category.store')}}" method="POST" enctype="multipart/form-data">
        @csrf


        <div class="mb-3">
            <label for="" class="form-label">Category Name</label>
            <input
                type="text" class="form-control" name="category_name" id="" aria-describedby="helpId" placeholder=""/>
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

        <button class="btn btn-dark">Insert Record!!</button>
    </form>
</div>


@include('adminfooter')