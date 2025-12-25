<?php
require 'function.php';

// ======================
// CEK TOKEN
// ======================
if (!isset($_GET['token'])) {
    die("Token tidak valid");
}

$token = $_GET['token'];
$tokenHash = hash("sha256", $token);

// Cari token
$stmt = mysqli_prepare($conn,
    "SELECT email, reset_expiry FROM buatakun
     WHERE reset_token=?"
);
mysqli_stmt_bind_param($stmt, "s", $tokenHash);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    die("Token tidak ditemukan");
}

// Cek expired
if (strtotime($user['reset_expiry']) < time()) {
    die("Token sudah kadaluarsa");
}

// ======================
// PROSES RESET PASSWORD
// ======================
if (isset($_POST['reset'])) {

    $password1 = $_POST['password'];
    $password2 = $_POST['password2'];

    if ($password1 == '' || $password2 == '') {
        echo "<script>alert('Password wajib diisi');</script>";
    } elseif ($password1 !== $password2) {
        echo "<script>alert('Password tidak sama');</script>";
    } else {

        // ⚠️ SESUAIKAN DENGAN SISTEM KAMU
        // Kalau login kamu masih plain text:
        $passwordBaru = $password1;

        // Update password & hapus token
        $stmt = mysqli_prepare($conn,
            "UPDATE buatakun
             SET password=?, reset_token=NULL, reset_expiry=NULL
             WHERE email=?"
        );
        mysqli_stmt_bind_param($stmt, "ss", $passwordBaru, $user['email']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        echo "<script>
            alert('Password berhasil direset');
            window.location='login.php';
        </script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Reset Password</title>
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
</head>

<body class="bg-primary">
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">
                                    Reset Password
                                </h3>
                            </div>
                            <div class="card-body">
                                <form method="post">
                                    <div class="form-group">
                                        <label class="small mb-1">
                                            Password Baru
                                        </label>
                                        <input class="form-control py-4"
                                               type="password"
                                               name="password"
                                               placeholder="Masukkan password baru">
                                    </div>

                                    <div class="form-group">
                                        <label class="small mb-1">
                                            Konfirmasi Password Baru
                                        </label>
                                        <input class="form-control py-4"
                                               type="password"
                                               name="password2"
                                               placeholder="Ulangi password baru">
                                    </div>

                                    <div class="form-group mt-4 mb-0">
                                        <button class="btn btn-primary btn-block"
                                                name="reset">
                                            Reset Password
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer text-center">
                                <div class="small">
                                    <a href="login.php">Kembali ke Login</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js"></script>
</body>
</html>
