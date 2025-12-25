<?php
// --- 1. PENGATURAN ERROR ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'function.php';
require 'cek.php';

// ==========================================
//  LOGIKA: TAMBAH BARANG KELUAR (BARU DITAMBAHKAN)
// ==========================================
if (isset($_POST['addbarangkeluar'])) {
    $barangnya = $_POST['barangnya'];
    $penerima  = $_POST['penerima'];
    $qty       = $_POST['qty'];

    // Cek Stok Sekarang
    $cekstoksekarang = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$barangnya'");
    $ambildatanya    = mysqli_fetch_array($cekstoksekarang);

    $stoksekarang    = $ambildatanya['stock'];

    // Validasi: Apakah stok cukup?
    if ($stoksekarang >= $qty) {
        // Kalau cukup, kurangi stok
        $tambahkanstocksekarangdenganquantity = $stoksekarang - $qty;

        // Masukkan ke tabel keluar
        $addtokeluar = mysqli_query($conn, "INSERT INTO keluar (idbarang, penerima, qty) VALUES('$barangnya','$penerima','$qty')");
        
        // Update stok barang
        $updatestokkeluar = mysqli_query($conn, "UPDATE stock SET stock='$tambahkanstocksekarangdenganquantity' WHERE idbarang='$barangnya'");

        if ($addtokeluar && $updatestokkeluar) { header('location:keluar.php'); } else { echo "Gagal: " . mysqli_error($conn); }
    } else {
        // Kalau stok tidak cukup
        echo "
        <script>
            alert('Stok saat ini tidak mencukupi!');
            window.location.href='keluar.php';
        </script>
        ";
    }
}

// ==========================================
//  LOGIKA: UPDATE BARANG KELUAR
// ==========================================
if (isset($_POST['updatebarangkeluar'])) {
    $idk      = $_POST['idk']; // idkeluar
    $idb      = $_POST['idb']; // idbarang
    $qty      = $_POST['qty']; // qty baru inputan user
    $penerima = $_POST['penerima'];

    // Ambil data stok saat ini
    $lihatstock = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idb'");
    $stocknya   = mysqli_fetch_array($lihatstock);
    $stockskrg  = $stocknya['stock'];

    // Ambil data qty lama dari transaksi keluar ini
    $qtyskrg    = mysqli_query($conn, "SELECT * FROM keluar WHERE idkeluar='$idk'");
    $qtynya     = mysqli_fetch_array($qtyskrg);
    $qtylama    = $qtynya['qty'];

    // --- LOGIKA PERHITUNGAN STOK ---
    if ($qty > $qtylama) {
        // Jika user ubah angka jadi lebih BESAR (Misal: 10 -> 15), stok dikurangi lagi selisihnya (5)
        $selisih = $qty - $qtylama;
        
        if ($selisih > $stockskrg) {
            echo "<script>alert('Stok tidak mencukupi untuk update data ini!'); window.location.href='keluar.php';</script>";
            exit;
        }

        $kurangin       = $stockskrg - $selisih;
        $kurangistock   = mysqli_query($conn, "UPDATE stock SET stock='$kurangin' WHERE idbarang='$idb'");
        $updatenya      = mysqli_query($conn, "UPDATE keluar SET qty='$qty', penerima='$penerima' WHERE idkeluar='$idk'");
        
        if ($kurangistock && $updatenya) { header('location:keluar.php'); } else { header('location:keluar.php'); }

    } else {
        // Jika user ubah angka jadi lebih KECIL (Misal: 10 -> 5), selisih (5) dikembalikan ke stok
        $selisih        = $qtylama - $qty;
        $kurangin       = $stockskrg + $selisih;
        
        $kurangistock   = mysqli_query($conn, "UPDATE stock SET stock='$kurangin' WHERE idbarang='$idb'");
        $updatenya      = mysqli_query($conn, "UPDATE keluar SET qty='$qty', penerima='$penerima' WHERE idkeluar='$idk'");
        
        if ($kurangistock && $updatenya) { header('location:keluar.php'); } else { header('location:keluar.php'); }
    }
}

// ==========================================
//  LOGIKA: HAPUS BARANG KELUAR
// ==========================================
if (isset($_POST['hapusbarangkeluar'])) {
    $idk = $_POST['idk'];
    $idb = $_POST['idb'];
    $qty = $_POST['qty']; 
    
    // Kembalikan stok ke gudang (karena batal keluar)
    $getdatastock   = mysqli_query($conn, "SELECT * FROM stock WHERE idbarang='$idb'");
    $data           = mysqli_fetch_array($getdatastock);
    $stok           = $data['stock'];
    
    $selisih        = $stok + $qty; // Stok bertambah kembali
    
    $update         = mysqli_query($conn, "UPDATE stock SET stock='$selisih' WHERE idbarang='$idb'");
    $hapusdata      = mysqli_query($conn, "DELETE FROM keluar WHERE idkeluar='$idk'");
    
    if ($update && $hapusdata) { header('location:keluar.php'); } else { header('location:keluar.php'); }
}

// --- AMBIL DATA KE ARRAY ---
$data_keluar = [];
$ambilsemuadatastock = mysqli_query($conn,"SELECT * FROM keluar k JOIN stock s ON k.idbarang = s.idbarang");
if ($ambilsemuadatastock) {
    while ($row = mysqli_fetch_array($ambilsemuadatastock)) {
        $data_keluar[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Barang Keluar - Gudangku</title>
    
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* =========================================
           GLASSMORPHISM DARK THEME CSS
           ========================================= */
        body { 
            font-family: 'Quicksand', sans-serif; 
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
            min-height: 100vh;
            color: #e0e0e0;
        }
        
        /* Navbar & Sidebar Transparent */
        .sb-topnav { 
            background-color: rgba(0, 0, 0, 0.6) !important; 
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: none !important;
        }
        .sb-sidenav-dark { 
            background-color: rgba(0, 0, 0, 0.6) !important; 
            backdrop-filter: blur(10px);
        }
        
        /* Menu Links */
        .sb-sidenav-menu .nav-link { color: rgba(255,255,255,0.7); transition: 0.3s; }
        .sb-sidenav-menu .nav-link:hover { color: #fff; background-color: rgba(255,255,255,0.1); }
        .sb-sidenav-menu .nav-link.active { color: #1abc9c; background-color: rgba(26, 188, 156, 0.1); border-left: 4px solid #1abc9c; }
        
        /* Menu Rekapan Glowing */
        .sb-sidenav-menu-heading.text-warning { color: #ffd700 !important; text-shadow: 0 0 10px rgba(255, 215, 0, 0.5); margin-top: 15px; }
        .menu-rekapan:hover { background: rgba(23, 162, 184, 0.2) !important; color: #17a2b8 !important; transform: translateX(5px); }
        .sb-nav-link-icon.text-info { color: #17a2b8 !important; }

        /* Card (Glass Effect) */
        .card { 
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px; 
            color: #fff;
        }
        .card-header { background-color: rgba(255, 255, 255, 0.05) !important; border-bottom: 1px solid rgba(255, 255, 255, 0.1); color: #fff; }
        
        /* Table Styling */
        table.table tbody tr td { color: #fff !important; border-top: 1px solid rgba(255,255,255,0.1) !important; vertical-align: middle; }
        .table thead th { background-color: rgba(0,0,0,0.3); color: white; border: none; }
        .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.1) !important; }
        
        /* DataTables Fixes */
        .dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate { color: #fff !important; }
        
        /* Inputs */
        .form-control, .custom-select { background-color: rgba(0, 0, 0, 0.4) !important; border: 1px solid rgba(255, 255, 255, 0.2) !important; color: #fff !important; }
        
        /* Buttons */
        .btn-primary { background: linear-gradient(45deg, #1abc9c, #16a085); border: none; }
        .btn-warning { background: linear-gradient(45deg, #f1c40f, #d4ac0d); border: none; color: #fff; }
        .btn-danger { background: linear-gradient(45deg, #e74c3c, #c0392b); border: none; }
        
        /* Pagination */
        .page-item .page-link { background-color: rgba(0,0,0,0.3); border-color: rgba(255,255,255,0.1); color: #fff; }
        .page-item.active .page-link { background-color: #1abc9c; border-color: #1abc9c; color: #000; font-weight: bold; }
        .page-item.disabled .page-link { background-color: rgba(0,0,0,0.1); color: #6c757d; }

        /* Modal (Reset to White) */
        .modal-content { background-color: #fff; color: #333; }
        .modal-body .form-control { background-color: #fff !important; color: #333 !important; border: 1px solid #ced4da !important; }
    </style>
</head>

<body class="sb-nav-fixed">
    
    <nav class="sb-topnav navbar navbar-expand navbar-dark">
        <a class="navbar-brand font-weight-bold pl-3" href="index.php">
            <i class="fas fa-warehouse mr-2"></i> GUDANGKU
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 ml-auto mr-3" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu Utama</div>
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-boxes"></i></div> Stok Barang
                        </a>
                        <a class="nav-link" href="masuk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-arrow-circle-down" style="color: #2ecc71;"></i></div> Barang Masuk
                        </a>
                        <a class="nav-link active" href="keluar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-arrow-circle-up" style="color: #e74c3c;"></i></div> Barang Keluar
                        </a>
                        
                        <div class="sb-sidenav-menu-heading text-warning">Laporan</div>
                        <a class="nav-link menu-rekapan" href="laporan.php">
                            <div class="sb-nav-link-icon text-info"><i class="fas fa-clipboard-list"></i></div>
                            Laporan Stok Lengkap
                        </a>
                        <hr class="sidebar-divider my-2" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        
                        <div class="sb-sidenav-menu-heading">Admin</div>
                        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
                            <div class="sb-nav-link-icon"><i class="fas fa-power-off text-danger"></i></div> Logout
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer" style="background-color: transparent; border-top: 1px solid rgba(255,255,255,0.1);">
                    <div class="small">Login sebagai:</div> Admin Gudang
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                        <div>
                            <h1 class="h3 mb-0 text-white font-weight-bold">Barang Keluar</h1>
                            <p class="text-white-50 mb-0 small">Riwayat pengeluaran barang dari gudang.</p>
                        </div>
                        <button type="button" class="btn btn-danger shadow-sm px-4" data-toggle="modal" data-target="#myModal">
                            <i class="fas fa-minus fa-sm text-white-50 mr-2"></i> Catat Barang Keluar
                        </button>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table mr-1 text-primary"></i> Data Riwayat Keluar
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Nama Barang</th>
                                            <th class="text-center">Jumlah Keluar</th>
                                            <th>Penerima</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // LOOP 1: Tampilkan Tabel
                                        foreach ($data_keluar as $data) {
                                            $idk        = $data['idkeluar'];
                                            $idb        = $data['idbarang'];
                                            $tanggal    = $data['tanggal'];
                                            $namabarang = $data['namabarang'];
                                            $qty        = $data['qty'];
                                            $penerima   = $data['penerima'];
                                        ?>
                                        <tr>
                                            <td><?= $tanggal ?></td>
                                            <td class="font-weight-bold"><?= $namabarang ?></td>
                                            <td class="text-center">
                                                <span class="badge badge-danger px-3 py-2 rounded-pill" style="background-color: #c0392b; color: white;">
                                                    <i class="fas fa-arrow-down mr-1"></i> <?= $qty ?>
                                                </span>
                                            </td>
                                            <td class="text-white-50"><?= $penerima ?></td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-warning btn-sm text-white" data-toggle="modal" data-target="#edit<?=$idk;?>" title="Edit">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#delete<?=$idk;?>" title="Hapus">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php } // End Loop 1 ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> 
                </div>
            </main>
        </div>
    </div>

    <?php foreach ($data_keluar as $data) { 
        $idk        = $data['idkeluar'];
        $idb        = $data['idbarang'];
        $namabarang = $data['namabarang'];
        $qty        = $data['qty'];
        $penerima   = $data['penerima'];
    ?>
    
        <div class="modal fade" id="edit<?=$idk;?>">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i>Edit Data Keluar</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="font-weight-bold small text-dark">Nama Barang</label>
                                <input type="text" class="form-control" value="<?=$namabarang;?>" readonly style="background-color: #e9ecef;">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold small text-dark">Jumlah Keluar</label>
                                <input type="number" name="qty" value="<?=$qty;?>" class="form-control" required>
                                <small class="text-muted">Jika jumlah ditambah, pastikan stok gudang mencukupi.</small>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold small text-dark">Penerima / Tujuan</label>
                                <input type="text" name="penerima" value="<?=$penerima;?>" class="form-control" required>
                            </div>
                            <input type="hidden" name="idb" value="<?=$idb;?>">
                            <input type="hidden" name="idk" value="<?=$idk;?>">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning text-white" name="updatebarangkeluar">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="delete<?=$idk;?>">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title font-weight-bold"><i class="fas fa-exclamation-triangle mr-2"></i>Hapus Data</h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <form method="post">
                        <div class="modal-body text-center p-4">
                            <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                            <p class="text-dark">Apakah Anda yakin ingin menghapus data ini?</p>
                            <div class="alert alert-success" role="alert">
                                <small><b>Info:</b> Stok barang <b><?=$namabarang;?></b> akan dikembalikan (bertambah) sejumlah <b><?=$qty;?></b> unit.</small>
                            </div>
                            <input type="hidden" name="idb" value="<?=$idb;?>">
                            <input type="hidden" name="qty" value="<?=$qty;?>">
                            <input type="hidden" name="idk" value="<?=$idk;?>">
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-light px-4" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger px-4" name="hapusbarangkeluar">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php } // End Loop 2 ?>

    <div class="modal fade" id="myModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-minus-circle mr-2"></i>Catat Barang Keluar</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <form method="post">
                    <div class="modal-body p-4">
                        <div class="form-group">
                            <label class="small font-weight-bold text-secondary">PILIH BARANG</label>
                            <select name="barangnya" class="form-control" required>
                                <option value="" hidden>-- Pilih Barang --</option>
                                <?php
                                    $ambilsemuadatanya = mysqli_query($conn,"SELECT * FROM stock");
                                    while ($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
                                        $namabarangnya = $fetcharray ['namabarang'];
                                        $idbarangnya = $fetcharray ['idbarang'];
                                ?>
                                <option value="<?=$idbarangnya;?>"><?= $namabarangnya; ?></option>
                                <?php
                                    }
                                ?>            
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold text-secondary">JUMLAH KELUAR</label>
                            <input type="number" name="qty" class="form-control" placeholder="0" required>
                            <small class="text-muted">Pastikan stok mencukupi.</small>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold text-secondary">PENERIMA / TUJUAN</label>
                            <input type="text" name="penerima" class="form-control" placeholder="Contoh: Divisi HRD" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger" name="addbarangkeluar">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="logoutModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <i class="fas fa-sign-out-alt fa-3x text-secondary mb-3"></i>
                    <h5 class="font-weight-bold mb-3 text-dark">Konfirmasi Keluar</h5>
                    <p class="text-muted">Apakah Anda yakin ingin mengakhiri sesi ini?</p>
                    <div class="mt-4">
                        <button type="button" class="btn btn-light px-4 mr-2" data-dismiss="modal">Batal</button>
                        <a href="logout.php" class="btn btn-danger px-4">Keluar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/datatables-demo.js"></script>

</body>
</html>