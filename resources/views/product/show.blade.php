@include('adminheader')

<div class="container">
    
<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
    <div class="analytics-sparkle-line reso-mg-b-30 row">
        <img class="card-img-top m-t-5 col" src="{{$product->product_pic}}" alt="product" width="70%" />
        <div class="analytics-content col">
            <h5 class="card-title">Name: {{$product->product_name}}</h5>
            <p class="card-text">Description: {{$product->product_desc}}</p>
            <p class="card-text">Price: {{$product->product_price}}</p>
            <p class="card-text">Discount: {{$product->product_discount}}</p>
            <p class="card-text">Category: {{$product->category}}</p>
            <p class="card-text">Dimension: {{$product->dimension}}</p>
            <p class="card-text">Weight: {{$product->weight}}</p>
            <p class="card-text">Color: {{$product->color}}</p>   
        </div>
    </div>
    <div class="col-lg-12 m-t-3">
        <div class="payment-adress">
            <a href=""class="btn btn-primary waves-effect waves-light" style="margin-top: 20px; margin-bottom:20px" width="">back</a>
        </div>
    </div>
</div>
</div>
@include('adminfooter')