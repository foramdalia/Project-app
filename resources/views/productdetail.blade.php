@include('header')
<link rel="stylesheet" href="{{asset('style1.css')}}" />
{{-- <link rel="stylesheet" href="{{asset('style.css')}}" /> --}}
{{-- <link href="{{asset('css/style.css')}}" rel="stylesheet"> --}}

    <div class="row m-5">
        <div class="col-lg-12 col-md-12">
            <div class="ltn__shop-details-inner mb-60">
                <div class="row">
                    <div class="col-md-6">
                        <div class="ltn__shop-details-img-gallery">
                            <div class="ltn__shop-details-large-img">
                                <div class="single-large-img">
                                    <a href="#" data-rel="lightcase:myCollection">
                                        <img src="{{$product->product_pic}}" alt="Image">
                                    </a>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="modal-product-info shop-details-info pl-0">
                            <div class="product-ratting">
                                <ul>
                                    <li><a href="#"><i class="fas fa-star"></i></a></li>
                                    <li><a href="#"><i class="fas fa-star"></i></a></li>
                                    <li><a href="#"><i class="fas fa-star"></i></a></li>
                                    <li><a href="#"><i class="fas fa-star-half-alt"></i></a></li>
                                    <li><a href="#"><i class="far fa-star"></i></a></li>
                                    <li class="review-total"> <a href="#"> ( 95 Reviews )</a></li>
                                </ul>
                            </div>
                            <h3>{{$product->product_name}}</h3>
                            <div class="product-price">
                                <span>{{$product->product_price}} ₹</span>
                                <del>{{$product->product_discount}}</del>
                            </div>
                            <div class="modal-product-meta ltn__product-details-menu-1">
                                <ul>
                                    <li>
                                        <strong><b>Category:</b>  {{$product->category}} </strong>

                                        <span class="badge position-static bg-dark rounded-0">SAVE </span>
                                    </li>
                                    <li>
                                        <strong><b>Description:</b>{{$product->product_desc}}</strong>

                                    </li>
                                    <li>
                                        <strong><b>Weight:</b>{{$product->weight}}</strong>

                                    </li>
                                    <li>
                                        <strong><b>Dimension:</b>{{$product->dimension}}</strong>

                                    </li>
                                    <li>
                                        <strong><b>Color:</b>  {{$product->color}} </strong>

                                    </li>
                                </ul>
                            </div>
                            <div class="ltn__product-details-menu-2">

                                <ul>
                                   
                                    <li>
                                        <a href="/addcart/{{$product->_id}}" class="theme-btn-1 btn btn-danger" title="Add to Cart">
                                            <i class="fas fa-shopping-cart"></i>
                                            <span>ADD TO CART</span>
                                        </a>
                                    </li>
                                </ul>
                                @if (Session::has('success'))
                                <div class="alert alert-primary" role="alert">
                                        {{Session::get('success')}}
                                </div>
                                @endif
                            </div>
                            <div class="ltn__product-details-menu-3">
                                <ul>
                                    <li>
                                        <a href="#" class="" title="Wishlist" data-bs-toggle="modal" data-bs-target="#liton_wishlist_modal">
                                            <i class="far fa-heart"></i>
                                            <span>Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li>
                                        
                                    </li>
                                </ul>
                            </div>
                            <hr>
                            <div class="ltn__social-media">
                                <ul>
                                    <li>Share:</li>
                                    <li><a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#" title="Twitter"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#" title="Linkedin"><i class="fab fa-linkedin"></i></a></li>
                                    <li><a href="#" title="Instagram"><i class="fab fa-instagram"></i></a></li>
                                    
                                </ul>
                            </div>
                            <hr>
                            <div class="ltn__safe-checkout">
                                <h5>Guaranteed Safe Checkout</h5>
                                <img src="/images/11.png" alt="Payment Image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
       
    </div>
</div>
@include('footer')