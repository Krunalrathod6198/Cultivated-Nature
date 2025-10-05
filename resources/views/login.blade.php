<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.css" rel="stylesheet">

</head>
<body>
   
        <div class="box">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center p-5">
                        <form action="/login_user" method="POST">
                            @csrf
                        <h3 class="text-white">Login Now!</h3>
                        <div class="input-group mt-4 ">
                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">
                          </div>
                          <div class="input-group mt-4">
                            <span class="input-group-text" id="basic-addon1"><i class="bi bi-key"></i></span>
                            <input type="text" name="password" class="form-control" placeholder="password" aria-label="Username" aria-describedby="basic-addon1">
                          </div>
                          <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-primary" type="submit">Log In</button>
                          </div>
                          <div class="d-grid gap-2 p-1 mt-2">
                            <a href=" " class="text-white text-decoration-none">Forget Password??</a>
                          </div>
                          <div class="mt-3">
                            <div class="row justify-content-center" id="ico">
                                <div class="col-2">
                                    <i class="bi bi-instagram"></i>
                                </div>
                                <div class="col-2">
                                    <i class="bi bi-facebook"></i>
                                </div>
                                <div class="col-2">
                                    <i class="bi bi-whatsapp"></i>
                                </div>                                
                            </div>                            
                          </div>
                          <div class="d-grid gap-2 p-1">
                           <p class=" text-white">Dno't have an account?? <a href="/register" class="text-white text-decoration-none">Register Now!!</a></p>
                          </div>

                    
                        </div>
                    </form>
                </div>
            </div>
        </div>
    


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.all.min.js"></script>


    @if (Session::get('success'))
    <script>
        Swal.fire({
        position: "top-end",
        icon: "success",
        title: "{{ Session::get('success') }}",
        showConfirmButton: false,
        timer: 1500
    });
    </script>        
    @endif

</body>
</html>