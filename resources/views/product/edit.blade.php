@include('adminheader')
<div class="container">
<h1 class="text-center">Add Product</h1>
<hr>

<div class="row justify-content-center">
    <div class="col-8">
<form action="{{ route('product.update',$product->_id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('put')
    <div class="mb-3"  style="margin-bottom: 20px">
        <label for="" class="form-label">Name</label>
        <input type="text" class="form-control" name="product_name" value="{{$product->product_name}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('product_name')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class=""  style="margin-bottom: 20px">
        <label for="" class="form-label">Description</label>
        <input type="text" class="form-control" name="product_desc" value="{{$product->product_desc}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('product_desc')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3" style="margin-bottom: 20px">
        <label for="" class="form-label">Price</label>
        <input type="text" class="form-control" name="product_price" value="{{$product->product_price}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('product_price')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3" style="margin-bottom: 20px">
        <label for="" class="form-label">Discount</label>
        <input type="text" class="form-control" name="product_discount" value="{{$product->product_discount}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('product_discount')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3" style="margin-bottom: 20px">
        <label for="" class="form-label">Pic</label>
        <input type="file" class="form-control" name="product_pic" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('product_pic')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3" style="margin-bottom: 20px">
        <label for="" class="form-label">Category</label>
        <select name="category" id="" class="form-control">
            @foreach ($categories as $item)
                <option value="{{$item->category_name}}">{{$item->category_name}}</option>
            @endforeach
        </select>
        <span class="text-danger">
            @error('category')
                {{ $message }}
            @enderror
        </span>
    </div>

    


    <div class="mb-3" style="margin-bottom: 20px">
        <label for="" class="form-label">Dimesion</label>
        <input type="text" class="form-control" name="dimension" value="{{$product->dimension}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('dimension')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3" style="margin-bottom: 20px">
        <label for="" class="form-label">Weight</label>
        <input type="text" class="form-control" name="weight" value="{{$product->weight}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('weight')
                {{ $message }}
            @enderror
        </span>
    </div>

    <div class="mb-3" style="margin-bottom: 20px">
        <label for="" class="form-label">Color</label>
        <input type="text" class="form-control" name="color" value="{{$product->color}}" id="" aria-describedby="helpId"
            placeholder="" />

        <span class="text-danger">
            @error('color')
                {{ $message }}
            @enderror
        </span>
    </div>




    


    <div class="mb-3">

        <button type="submit" class="btn btn-danger">Add Product</button>
    </div>


</form>

</div>
</div>
</div>
@include('adminfooter')