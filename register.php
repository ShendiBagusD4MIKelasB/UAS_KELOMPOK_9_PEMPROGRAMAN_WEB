<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "stockbarang");

require 'function.php';

if (isset($_POST['buatakun'])) {

    $nama     = $_POST['firstname'].' '.$_POST['lastname'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirmpassword'];

    if ($password !== $confirm) {
        echo "<script>alert('Password tidak sama');</script>";
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn,"
            INSERT INTO buatakun (nama,email,password)
            VALUES ('$nama','$email','$hash')
        ");

        header("Location: login.php");
        exit;
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <link href="css/styles.css" rel="stylesheet">
</head>

<body class="bg-primary">

<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">

                            <!-- HEADER -->
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">
                                    Create Account
                                </h3>
                            </div>

                            <!-- BODY -->
                            <div class="card-body">
                                <form method="POST">

                                    <div class="form-row">
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="firstname"
                                                   class="form-control py-4"
                                                   placeholder="First Name" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="text" name="lastname"
                                                   class="form-control py-4"
                                                   placeholder="Last Name" required>
                                        </div>
                                    </div>

                                    <div class="form-group mb-3">
                                        <input type="email" name="email"
                                               class="form-control py-4"
                                               placeholder="Email" required>
                                    </div>

                                    <div class="form-row">
                                        <div class="col-md-6 mb-3">
                                            <input type="password" name="password"
                                                   class="form-control py-4"
                                                   placeholder="Password" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <input type="password" name="confirmpassword"
                                                   class="form-control py-4"
                                                   placeholder="Confirm Password" required>
                                        </div>
                                    </div>

                                    <button type="submit"
                                            name="buatakun"
                                            class="btn btn-primary btn-block mt-4">
                                        Create Account
                                    </button>

                                    <a href="login.php"
                                       class="btn btn-secondary btn-block mt-2">
                                        Go to Login
                                    </a>

                                </form>
                            </div>

                            <!-- FOOTER -->
                            <div class="card-footer text-center">
                                <small>
                                    <a href="login.php">Have an account? Go to login</a>
                                </small>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
