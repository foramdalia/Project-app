<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="favicon.png">

  <meta name="description" content="" />
  <meta name="keywords" content="bootstrap, bootstrap4" />

		<!-- Bootstrap CSS -->
		<link href="/asset/css/bootstrap.min.css" rel="stylesheet">
		<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
		<link href="/asset/css/tiny-slider.css" rel="stylesheet">
		<link href="/asset/css/style.css" rel="stylesheet">
		<title>Furni Free Bootstrap 5 Template for Furniture and Interior Design Websites by Untree.co </title>
	</head>

	<body>

		<!-- Start Header/Navigation -->
		<nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">

			<div class="container">
				<a class="navbar-brand" href="/"">Furni<span>.</span></a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="navbarsFurni">
					<ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
						<li class="nav-item active">
							<a class="nav-link" href="/">Home</a>
						</li>
						<li><a class="nav-link" href="/about">About us</a></li>
						<li><a class="nav-link" href="/contact">Contact us</a></li>
						<li><a class="nav-link" href="/shop">Shop</a></li>
						@if (session()->has('user'))
                            <li class="nav-item">
                                <a class="nav-link" href="/logout">
                                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                                </a>
                            </li>
                            <li class="nav-item">
                                <p>Hi, {{ session('user')->username }}!</p>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="/login">
                                    <i class="fa-solid fa-user"></i> Login
                                </a>
                            </li>
                        @endif
						
						<form class="d-flex" role="search" action="/search" method="POST">
							@csrf
							<input class="form-control me-2" type="search" name="search" placeholder="Search" aria-label="Search">
							<button class="btn btn-outline-success" type="submit">Search</button>
						  </form>
					</ul>

					<ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
						<li><a class="nav-link" href="#"><img src="/asset/images/user.svg"></a></li>
						<li><a class="nav-link" href="/cart"><img src="/asset/images/cart.svg"></a></li>
						{{-- @if (session('user'))	
						<li><a class="nav-link" href="/login"><button class="btn btn-danger">Logout</button></a></li>
						@else
						<li><a class="nav-link" href="/login"><button class="btn btn-primary">Login</button></a></li>
						@endif --}}
						
						
					</ul>
				</div>
			</div>
				
		</nav>



		<div class="hero">
			<div class="container">
				<div class="row justify-content-between">
					<div class="col-lg-5">
						<div class="intro-excerpt">
							<h1>Modern Interior <span clsas="d-block">Design Studio</span></h1>
							<p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit. Aliquam vulputate velit imperdiet dolor tempor tristique.</p>
							<p><a href="" class="btn btn-secondary rounded-pill me-2">Shop Now</a><a href="#" class="btn btn-white-outline rounded-pill">Explore</a></p>
						</div>
					</div>
					<div class="col-lg-7">
						<div class="hero-img-wrap">
							<img src="/asset/images/couch.png" class="img-fluid">
						</div>
					</div>
			</div>
			</div>	
		</div>
