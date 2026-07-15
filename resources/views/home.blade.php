@include('header')
<div class="container">
    <h1>Categories</h1>
    <div class="row">
        @foreach ($cats as $item)
            <div class="col-3">
                <div class="card">
                    <img class="card-img-top" style="height:200px; width: 300px;"  src="{{$item->category_pic }}" alt="Title" />
                    <div class="card-body">
                        <h4 class="card-title">{{$item->category_name }}</h4>
                        <a href="/shop1/{{$item->category_name }}" class="btn btn-primary">Show More...</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="container " style="margin-bottom:100px; ">
    <h1>Explore Our Products</h1>
    <div class="row">
        @foreach ($prods as $item)
        <div class="col-3">
            <div class="card">
                <img class="card-img-top" style="height:200px; width: 300px;"  src="{{$item->product_pic }}" alt="Title" />
                <div class="card-body">
                    <h4 class="card-title">{{$item->product_name }}</h4>
                    <h3 class="card-text text-danger">{{$item->product_price}} ₹</h3>

                </div>
                <div class="card-footer">
                    <a href="/more/{{$item->_id}}" class="btn btn-primary">Details</a>
                </div>
            </div>
        </div>
    @endforeach
    </div>
</div>

@include('footer')
