<?php
session_start();

/* ======================
   KONEKSI DATABASE
====================== */
$conn = mysqli_connect("localhost", "root", "", "stockbarang");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}


/* =========================
   TAMBAH BARANG BARU
========================= */
if (isset($_POST['addnewbarang'])) {
    $namabarang = $_POST['namabarang'];
    $deskripsi  = $_POST['deskripsi'];
    $stock      = $_POST['stock'];

    $query = mysqli_query($conn,
        "INSERT INTO stock (namabarang, deskripsi, stock)
         VALUES ('$namabarang','$deskripsi','$stock')"
    );

    header('location:index.php');
    exit;
}

/* =========================
   BARANG MASUK
========================= */
if (isset($_POST['barangmasuk'])) {
    $barangnya = $_POST['barangnya'];
    $penerima  = $_POST['penerima'];
    $qty       = $_POST['qty'];

    $cek = mysqli_query($conn, "SELECT stock FROM stock WHERE idbarang='$barangnya'");
    $data = mysqli_fetch_assoc($cek);

    $stockbaru = $data['stock'] + $qty;

    mysqli_query($conn,
        "INSERT INTO masuk (idbarang, keterangan, qty)
         VALUES ('$barangnya','$penerima','$qty')"
    );

    mysqli_query($conn,
        "UPDATE stock SET stock='$stockbaru'
         WHERE idbarang='$barangnya'"
    );

    header('location:masuk.php');
    exit;
}

/* =========================
   BARANG KELUAR
========================= */
if (isset($_POST['addbarangkeluar'])) {
    $barangnya = $_POST['barangnya'];
    $penerima  = $_POST['penerima'];
    $qty       = $_POST['qty'];

    $cek = mysqli_query($conn, "SELECT stock FROM stock WHERE idbarang='$barangnya'");
    $data = mysqli_fetch_assoc($cek);

    $stockbaru = $data['stock'] - $qty;

    mysqli_query($conn,
        "INSERT INTO keluar (idbarang, penerima, qty)
         VALUES ('$barangnya','$penerima','$qty')"
    );

    mysqli_query($conn,
        "UPDATE stock SET stock='$stockbaru'
         WHERE idbarang='$barangnya'"
    );

    header('location:keluar.php');
    exit;
}

/* =========================
   BUAT AKUN / REGISTER
========================= */
$conn = mysqli_connect("localhost", "root", "", "stockbarang");

if (isset($_POST['buatakun'])) {

    $nama = $_POST['firstname'] . ' ' . $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    if ($password != $confirmpassword) {
        echo "<script>alert('Password tidak sama!');</script>";
    } else {
        mysqli_query($conn, "
            INSERT INTO buatakun (nama, email, password, confirmpassword)
            VALUES ('$nama','$email','$password','$confirmpassword')
        ");

        header("Location: login.php");
        exit;
    }
}
$conn = mysqli_connect("localhost", "root", "", "stockbarang");

$error = "";
$success = "";

if (isset($_POST['reset'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // 🔍 CEK EMAIL DI BUATAKUN
    $cek = mysqli_query($conn,
        "SELECT * FROM buatakun WHERE email='$email'"
    );

    if (mysqli_num_rows($cek) == 0) {
        $error = "Email tidak terdaftar! Masukkan email yang valid.";
    } else {

        // 🔑 BUAT TOKEN
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", time() + 1800);

        // HAPUS TOKEN LAMA (JIKA ADA)
        mysqli_query($conn,
            "DELETE FROM password_reset WHERE email='$email'"
        );

        // SIMPAN TOKEN BARU
        mysqli_query($conn,
            "INSERT INTO password_reset (email, token, expires)
             VALUES ('$email','$token','$expires')"
        );

        $success = "Link reset password berhasil dibuat. (simulasi)";
        // nanti bisa kirim email
    }
}


// ... di bawah require 'cek.php';

// ===========================
//  LOGIKA EDIT BARANG
// ===========================
if (isset($_POST['updatebarang'])) {
    $idb        = $_POST['idb']; // idbarang yang mau diedit
    $namabarang = $_POST['namabarang'];
    $deskripsi  = $_POST['deskripsi'];

    // Query Update ke Database
    $update = mysqli_query($conn, "UPDATE stock SET namabarang='$namabarang', deskripsi='$deskripsi' WHERE idbarang='$idb'");

    if ($update) {
        header('location:index.php');
    } else {
        echo 'Gagal mengupdate data';
        header('location:index.php');
    }
}

// ===========================
//  LOGIKA HAPUS BARANG
// ===========================
if (isset($_POST['hapusbarang'])) {
    $idb = $_POST['idb'];

    // Query Delete ke Database
    $hapus = mysqli_query($conn, "DELETE FROM stock WHERE idbarang='$idb'");

    if ($hapus) {
        header('location:index.php');
    } else {
        echo 'Gagal menghapus data';
        header('location:index.php');
    }
}
/* =========================
   BARANG MASUK
========================= */
if (isset($_POST['barangmasuk'])) {
    $barangnya = $_POST['barangnya'];
    $penerima  = $_POST['penerima'];
    $qty       = $_POST['qty'];

    $cek = mysqli_query($conn, "SELECT stock FROM stock WHERE idbarang='$barangnya'");
    $data = mysqli_fetch_assoc($cek);

    // PERUBAHAN ADA DI SINI:
    // Awalnya (+) sekarang menjadi (-)
    $stockbaru = $data['stock'] - $qty; 

    mysqli_query($conn,
        "INSERT INTO masuk (idbarang, keterangan, qty)
         VALUES ('$barangnya','$penerima','$qty')"
    );

    mysqli_query($conn,
        "UPDATE stock SET stock='$stockbaru'
         WHERE idbarang='$barangnya'"
    );

    header('location:masuk.php');
    exit;
}
?>
