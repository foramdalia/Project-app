<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="register.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div class="signupbox">
        <div class="container text-center p-5">
            <form action="/register_user" method="POST">
                @csrf
                <h3 class="text-center my-3">Sign Up</h3>
                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-regular fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="Username" name="username"
                        aria-label="Username" aria-describedby="basic-addon1">
                </div>
                <span class="text-danger">
                    @error('username')
                        {{$message}}
                    @enderror
                </span>

                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-regular fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="Full Name" name="fullname"
                        aria-label="Full Name" aria-describedby="basic-addon1">
                </div>
                <span class="text-danger">
                    @error('fullname')
                        {{$message}}
                    @enderror
                </span>

                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-location-dot"></i></span>
                    <input type="text" class="form-control" placeholder="Address" name="address" aria-label="Address"
                        aria-describedby="basic-addon1"> 
                </div>
                <span class="text-danger">
                    @error('address')
                        {{$message}}
                    @enderror
                </span>

                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
                    <input type="text" class="form-control" placeholder="Password" name="password"
                        aria-label="Password" aria-describedby="basic-addon1">
                </div>
                <span class="text-danger">
                    @error('password')
                        {{$message}}
                    @enderror
                </span>

                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
                    <input type="text" class="form-control" placeholder="Confirm Password" name="con_password"
                        aria-label="Password" aria-describedby="basic-addon1">
                </div>
                <span class="text-danger">
                    @error('con_password')
                        {{$message}}
                    @enderror
                </span>

                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-envelope"></i></span>
                    <input type="email" class="form-control" placeholder="Email" name="email" aria-label="Email"
                        aria-describedby="basic-addon1">
                </div>
                <span class="text-danger">
                    @error('email')
                        {{$message}}
                    @enderror
                </span>

                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-phone"></i></span>
                    <input type="text" class="form-control" placeholder="Mobile Number" name="mobileno"
                        aria-label="Number" aria-describedby="basic-addon1">
                </div>
                <span class="text-danger">
                    @error('mobileno')
                        {{$message}}
                    @enderror
                </span>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-light justify-content-center">Log In</button>
                    <a href="" style="color:white;text-decoration: none;">Forgot Password</a>
                </div>

                <div class="mt-4 icon">
                    <i class="fa-brands fa-instagram me-4"></i>

                    <i class="fa-brands fa-facebook me-4"></i>

                    <i class="fa-brands fa-twitter me-4"></i>
                </div>
                <div class="r1">
                    <p class="my-2">Don't Have An Account?<a href="">Register Now</a></p>
                </div>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="
    https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js
    "></script>

    @if (Session::get('success'))
        <script>
            Swal.fire({
                icon: "success",
                title: "{{ Session::get('success') }}",
                showConfirmButton: false,
                timer: 2500
            });
        </script>
    @endif

</body>

</html>
