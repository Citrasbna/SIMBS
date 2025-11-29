<?php
    require("function.php");


    $error = "";
    $success = "";


    if(isset($_POST['tombol_register'])){


        // var_dump($_POST);
        if(register($_POST) === true){
            $success = "Register berhasil! Silakan login.";
            // echo $success;
        }else{
            $error = register($_POST);
            // echo $error;
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Page</title>


    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        body {
            background: lightyellow;
        }
        .login-card {
            margin-top: 25%;
            padding: 30px;
            border-radius: 10px;
            background: rgb(185, 34, 34);
            box-shadow: 0 4px 18px rgba(0,0,0,0.1);
        }
        button{
            background: lightyellow !important;
        }
    </style>
</head>
<body>


<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">


            <div class="login-card">


                <h3 class="text-center text-white mb-4">Register</h3>

                <?php if($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>


                <?php if($success) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>




                <form action="" method="POST">


                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-white">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan usernama..." autocomplete="off" required>
                    </div>


                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-white">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email..." autocomplete="off" required>
                    </div>


                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label fw-bold text-white">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password..." autocomplete="off" required>
                    </div>
                    <!-- Tombol Register -->
                    <button type="submit" name="tombol_register" class="btn text-danger w-100">Register</button>
                    <p class="mt-2 text-white">Sudah punnya akun? <a href="login.php">Login</a></p>
                </form>


            </div>


        </div>
    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>


