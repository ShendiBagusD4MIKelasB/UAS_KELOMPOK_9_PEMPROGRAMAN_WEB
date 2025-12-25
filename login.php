<?php
require 'function.php';

/* ======================
   JIKA SUDAH LOGIN
====================== */
if (isset($_SESSION['log'])) {
    header("Location: index.php");
    exit;
}

/* ======================
   PROSES LOGIN
====================== */
if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM buatakun WHERE email='$email' LIMIT 1"
    );

    if (mysqli_num_rows($query) === 1) {

        $data = mysqli_fetch_assoc($query);

        // VERIFIKASI PASSWORD (Plain text sesuai kodingan awalmu)
        if ($password == $data['password']) {

            $_SESSION['log']   = true;
            $_SESSION['email'] = $data['email'];
            $_SESSION['nama']  = $data['nama'];

            header("Location: index.php");
            exit;
        }
    }

    // JIKA GAGAL LOGIN
    echo "<script>
        alert('Email atau Password salah');
        window.location='login.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Gudangku</title>

    <link href="css/styles.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           STYLE KHUSUS (GLASSMORPHISM DARK THEME)
           ========================================= */
        body {
            font-family: 'Quicksand', sans-serif;
            /* Background Gradasi Gelap */
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
        }

        .card {
            /* Efek Kaca Transparan */
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .card-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .card-header h3 {
            color: #fff;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .card-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .text-muted, label, .small {
            color: #e0e0e0 !important; /* Warna teks terang */
        }

        /* Input Form Style */
        .form-control {
            background-color: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 5px;
        }

        .form-control:focus {
            background-color: rgba(0, 0, 0, 0.5);
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(26, 188, 156, 0.25);
            border-color: #1abc9c;
        }

        /* Tombol */
        .btn-primary {
            background: linear-gradient(45deg, #11998e, #38ef7d);
            border: none;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .btn-primary:hover {
            background: linear-gradient(45deg, #38ef7d, #11998e);
        }

        a.small {
            color: #38ef7d; /* Warna link hijau terang */
            text-decoration: none;
            transition: 0.3s;
        }
        
        a.small:hover {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">

                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">Login</h3>
                            </div>

                            <div class="card-body">
                                <form method="post">

                                    <div class="form-group">
                                        <label class="small mb-1">Email</label>
                                        <input type="email"
                                               name="email"
                                               class="form-control py-4"
                                               placeholder="Enter email address"
                                               required>
                                    </div>

                                    <div class="form-group">
                                        <label class="small mb-1">Password</label>
                                        <input type="password"
                                               name="password"
                                               class="form-control py-4"
                                               placeholder="Enter password"
                                               required>
                                    </div>

                                    <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <a class="small" href="password_recovery.php">Forgot Password?</a>
                                        
                                        <button type="submit"
                                                name="login"
                                                class="btn btn-primary px-4">
                                            Login
                                        </button>
                                    </div>

                                </form>
                            </div>

                            <div class="card-footer text-center">
                                <div class="small">
                                    <a href="register.php">Need an account? Sign up!</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
</body>
</html>