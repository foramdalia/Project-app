@include('adminheader')
<div class="container">
    <h2>Add Product</h2>
    <form class="d-flex" method="POST" action="{{route('category.store')}}" enctype="multipart/form-data">
        @csrf
        <div class="col">
            <div class="mb-3">
                <label for="" class="form-label">Category Name</label>
                <input type="text" name="category_name" id="" class="form-control" placeholder=""
                    aria-describedby="helpId" />
                    <span class="text-danger">@error('category_name')
                        {{$message}}
                    @enderror</span>
                
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Category Pic</label>
                <input type="file" name="category_pic" id="" class="form-control" placeholder=""
                    aria-describedby="helpId" />
                    <span class="text-danger">@error('category_pic')
                        {{$message}}
                    @enderror</span>
               
            </div>

            <button class="btn btn-primary" type="submit">Add</button>
            <button class="btn btn-danger" type="submit">Cancel</button>
            <a href="/category" class="btn btn-info">Back</a>
        </div>
    </form>

</div>
@include('adminfooter')
