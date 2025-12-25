<?php
// 1. Inisialisasi variabel agar tidak error "Undefined Variable"
$error = '';
$success = '';

// 2. Logika Dummy (Contoh jika tombol ditekan)
if (isset($_POST['reset'])) {
    $email = $_POST['email'];
    
    // Disini nanti logika cek ke database
    // Contoh sederhana:
    if (!empty($email)) {
        $success = "Link reset password telah dikirim ke email Anda.";
    } else {
        $error = "Email tidak boleh kosong.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Recovery - Gudangku</title>
    
    <link href="css/styles.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           STYLE KHUSUS (GLASSMORPHISM DARK THEME)
           ========================================= */
        body {
            font-family: 'Quicksand', sans-serif;
            /* Background Gradasi Gelap (Sama seperti Dashboard) */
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

        .text-muted {
            color: #d1d1d1 !important; /* Mengubah warna teks abu-abu agar terbaca di background gelap */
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
                        <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                            
                            <div class="card-header">
                                <h3 class="text-center my-4"><i class="fas fa-lock mr-2"></i>Password Recovery</h3>
                            </div>

                            <div class="card-body">
                                <div class="small mb-3 text-muted text-center">
                                    Masukkan email Anda dan kami akan mengirimkan instruksi untuk mereset password.
                                </div>

                                <?php if ($error): ?>
                                    <div class="alert alert-danger small border-0" style="background-color: rgba(220, 53, 69, 0.8); color: white;">
                                        <i class="fas fa-exclamation-circle mr-1"></i> <?= $error ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($success): ?>
                                    <div class="alert alert-success small border-0" style="background-color: rgba(40, 167, 69, 0.8); color: white;">
                                        <i class="fas fa-check-circle mr-1"></i> <?= $success ?>
                                    </div>
                                <?php endif; ?>

                                <form method="POST">
                                    <div class="form-group">
                                        <label class="small mb-1 text-white">Email Address</label>
                                        <input type="email" 
                                               name="email" 
                                               class="form-control py-4" 
                                               placeholder="Contoh: admin@gudangku.com" 
                                               required />
                                    </div>

                                    <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <a class="small" href="login.php">Kembali ke Login</a>
                                        <button type="submit" name="reset" class="btn btn-primary px-4">
                                            Reset Password
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            <div class="card-footer text-center">
                                <div class="small"><a href="register.php">Belum punya akun? Daftar!</a></div>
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