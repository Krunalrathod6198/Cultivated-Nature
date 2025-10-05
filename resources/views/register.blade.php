<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resigter</title>
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
{{-- @php
    print_r($errors);
@endphp  --}}
    <div class="box1 m-4">
        <div class="container p-5 text-center">
            <div class="row">
                <div class="col-12">
                    <h2 style="color: white;">Resigter Now..!</h2>

                    <form action="/register_user" method="POST">
                        @csrf
                        <div class="input-group mt-3">
                            <span class="input-group-text" style="background-color: lightblue;"><i class="fa-solid fa-user"></i></span>
                            <input type="text" class="form-control" name="fullname" placeholder="Full Name">
                        </div>
                        <span class="text-danger">
                            @error('fullname')
                                {{$message}}
                            @enderror
                        </span>

                        <div class="input-group mt-2">
                            <span class="input-group-text" style="background-color: lightblue;"><i class="fa-regular fa-user"></i></span>
                            <input type="text" class="form-control" name="username" placeholder="Username">
                        </div>
                        <span class="text-danger">
                            @error('username')
                                {{$message}}
                            @enderror
                        </span>

                        <div class="input-group mt-2">
                            <span class="input-group-text" style="background-color: lightblue;"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" name="password" placeholder="Password">
                        </div>
                        <span class="text-danger">
                            @error('password')
                                {{$message}}
                            @enderror
                        </span>
                        

                        <div class="input-group mt-2">
                            <span class="input-group-text" style="background-color: lightblue;"><i class="fa-solid fa-key"></i></span>
                            <input type="password" class="form-control" name="con_password" placeholder="Confirm Password">
                        </div>
                        <span class="text-danger">
                            @error('con_password')
                                {{$message}}
                            @enderror
                        </span>

                        <div class="input-group mt-2">
                            <span class="input-group-text" style="background-color: lightblue;"><i class="fa-solid fa-envelope"></i></span>
                            <input type="text" class="form-control" name="email" placeholder="Email">
                        </div>
                        <span class="text-danger">
                            @error('email')
                                {{$message}}
                            @enderror
                        </span>

                        <div class="input-group mt-2">
                            <span class="input-group-text" style="background-color: lightblue;"><i class="fa-solid fa-mobile-screen-button"></i></span>
                            <input type="text" class="form-control" name="mobileno" placeholder="Mobile Number">
                        </div>
                        <span class="text-danger">
                            @error('mobileno')
                                {{$message}}
                            @enderror
                        </span>

                        <div class="input-group mt-2">
                            <span class="input-group-text" style="background-color: lightblue;"><i class="fa-solid fa-house"></i></span>
                            <input type="text" class="form-control" name="address" placeholder="Enter Address">
                        </div>
                        <span class="text-danger">
                            @error('address')
                                {{$message}}
                            @enderror
                        </span>

                        <div class="d-grid gap-2 input-group mt-4">
                            <button class="btn btn-outline-light" type="submit">Resigter Now</button>
                        </div>
                        

                        <div class="row justify-content-center align-content-center mt-2" id="i1">
                            <div class="col-2">
                                <i class="fa-brands fa-facebook"></i>
                            </div>

                            <div class="col-2">
                                <i class="fa-brands fa-instagram"></i>
                            </div>

                            <div class="col-2">
                                <i class="fa-brands fa-twitter"></i>
                            </div>
                        </div>

                        <p style="color: white;" class="mt-2">You Already Have An Account ? <a href="/login" class="text-light text-decoration-none">Log in Now...</a> </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    


</body>
</html>
