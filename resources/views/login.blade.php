<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

   

    <div class="loginbox">
        <div class="container text-center p-5">
            <form action="/login_user" method="POST">
                @csrf
                <h3 class="text-center my-5">Login In Now!!!</h3>
                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-regular fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="Username" aria-label="Username" name="username"
                        aria-describedby="basic-addon1">
                </div>

                <div class="input-group my-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-key"></i></span>
                    <input type="text" class="form-control" placeholder="Password" aria-label="Password" name="password"
                        aria-describedby="basic-addon1">
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-outline-light justify-content-center">Log In</button>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>

@if (Session::get('success'))
<script>
    Swal.fire({
    icon: "error",
    title: "{{Session::get('success')}}",
    showConfirmButton: false,
    timer: 2500
  });
  </script>
@endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>