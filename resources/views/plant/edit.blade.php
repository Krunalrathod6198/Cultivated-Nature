@include('adminnav')
<div class="card">
    <div class="card-header">
        <h2>Add plant</h2>
    </div>
    <div class="card-body">
        <form action="{{ route('plant.update',$plant->_id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="mb-3">
                <label for="" class="form-label">Category</label>
                <select name="category" id="" class="form-control">
                    @foreach ($categories as $item)
                        <option value="{{ $item->category_name }}"
                            {{ $plant->category == $item->category_name ? 'selected' : '' }}>
                            {{ $item->category_name }}
                        </option>
                    @endforeach
                </select>
            
                <span class="text-danger">
                    @error('category')
                        {{ $message }}
                    @enderror
                </span>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Product Name</label>
                <input type="text" class="form-control" name="product_name" value="{{$plant->product_name}}" id="" aria-describedby="helpId"
                    placeholder="" />
                <small id="helpId" class="form-text text-muted">Help text</small>
            </div>
            <span class="text-danger">
                @error('Product_name')
                    {{ $message }}
                @enderror
            </span>

            <div class="mb-3">
                <label for="" class="form-label">Product Description</label>
                <textarea type="text" class="form-control" name="product_desc"  value="{{$plant->product_desc}}" id="" aria-describedby="helpId"
                    placeholder="" ></textarea>
                <small id="helpId" class="form-text text-muted">Help text</small>
            </div>
            <span class="text-danger">
                @error('Product_desc')
                    {{ $message }}
                @enderror
            </span>

            <div class="mb-3">
                <label for="" class="form-label">Product Discount</label>
                <input type="text" class="form-control" name="product_discount"  value="{{$plant->product_discount}}" id="" aria-describedby="helpId"
                    placeholder="" />
                <small id="helpId" class="form-text text-muted">Help text</small>
            </div>
            <span class="text-danger">
                @error('Product_discount')
                    {{ $message }}
                @enderror
            </span>

            <div class="mb-3">
                <label for="" class="form-label">Product Price</label>
                <input type="text" class="form-control" name="product_price"  value="{{$plant->product_price}}" id="" aria-describedby="helpId"
                    placeholder="" />
                <small id="helpId" class="form-text text-muted">Help text</small>
            </div>
            <span class="text-danger">
                @error('Product_price')
                    {{ $message }}
                @enderror
            </span>

            

            <div class="mb-3">
                <label for="" class="form-label">Product Pics</label>
                <input type="file" class="form-control" name="product_pic"  value="{{$plant->product_pic}}" id="" aria-describedby="helpId"
                    placeholder="" />
                <small id="helpId" class="form-text text-muted">Help text</small>
            </div>
            <span class="text-danger">
                @error('Product_pic')
                    {{ $message }}
                @enderror
            </span>

            <div class="mb-3">
                <label for="" class="form-label">Care Tips</label>
                <textarea type="text" class="form-control" name="care_tips"  value="{{$plant->care_tips}}" id="" aria-describedby="helpId"
                    placeholder="" ></textarea>
                <small id="helpId" class="form-text text-muted">Help text</small>
            </div>
            <span class="text-danger">
                @error('care_tips')
                    {{ $message }}
                @enderror
            </span>

            <button class="btn btn-dark">Update Record!!</button>
        </form>
    </div>
</div>


@include('adminfooter')
