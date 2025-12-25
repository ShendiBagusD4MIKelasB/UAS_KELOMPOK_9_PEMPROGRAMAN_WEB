<?php
require 'function.php';
require 'cek.php';

// --- LOGIKA FILTER TANGGAL ---
$mulai   = isset($_POST['tgl_mulai']) ? $_POST['tgl_mulai'] : NULL;
$selesai = isset($_POST['tgl_selesai']) ? $_POST['tgl_selesai'] : NULL;

// Query Dasar (Menggunakan UNION ALL untuk menggabungkan Masuk & Keluar)
if ($mulai && $selesai) {
    // Jika ada filter tanggal
    $query = "SELECT 'Masuk' as tipe, m.idmasuk as id, m.idbarang, m.tanggal, m.qty, m.keterangan as info, s.namabarang 
              FROM masuk m JOIN stock s ON m.idbarang = s.idbarang 
              WHERE m.tanggal BETWEEN '$mulai' AND '$selesai'
              UNION ALL
              SELECT 'Keluar' as tipe, k.idkeluar as id, k.idbarang, k.tanggal, k.qty, k.penerima as info, s.namabarang 
              FROM keluar k JOIN stock s ON k.idbarang = s.idbarang 
              WHERE k.tanggal BETWEEN '$mulai' AND '$selesai'
              ORDER BY tanggal DESC";
} else {
    // Jika tidak ada filter (Tampilkan Semua)
    $query = "SELECT 'Masuk' as tipe, m.idmasuk as id, m.idbarang, m.tanggal, m.qty, m.keterangan as info, s.namabarang 
              FROM masuk m JOIN stock s ON m.idbarang = s.idbarang 
              UNION ALL
              SELECT 'Keluar' as tipe, k.idkeluar as id, k.idbarang, k.tanggal, k.qty, k.penerima as info, s.namabarang 
              FROM keluar k JOIN stock s ON k.idbarang = s.idbarang 
              ORDER BY tanggal DESC";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Laporan Stok - Gudangku</title>
    
    <link href="css/styles.css" rel="stylesheet" />
    
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css" rel="stylesheet" />
    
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
        .sb-sidenav-menu .nav-link.active { color: #17a2b8; background-color: rgba(23, 162, 184, 0.1); border-left: 4px solid #17a2b8; }
        
        /* Menu Rekapan */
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
        .btn-info { background: linear-gradient(45deg, #17a2b8, #117a8b); border: none; }
        
        /* Pagination */
        .page-item .page-link { background-color: rgba(0,0,0,0.3); border-color: rgba(255,255,255,0.1); color: #fff; }
        .page-item.active .page-link { background-color: #17a2b8; border-color: #17a2b8; color: #fff; font-weight: bold; }
        .page-item.disabled .page-link { background-color: rgba(0,0,0,0.1); color: #6c757d; }

        /* Filter Styles */
        .filter-label { color: #e0e0e0; font-size: 0.9rem; font-weight: bold; }
        
        /* Export Buttons (DataTables) */
        .dt-button { 
            background: rgba(255,255,255,0.1) !important; 
            color: white !important; 
            border: 1px solid rgba(255,255,255,0.2) !important; 
            border-radius: 5px !important;
        }
        .dt-button:hover { background: rgba(255,255,255,0.3) !important; }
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
                        <a class="nav-link" href="keluar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-arrow-circle-up" style="color: #e74c3c;"></i></div> Barang Keluar
                        </a>
                        
                        <div class="sb-sidenav-menu-heading text-warning">Laporan</div>
                        <a class="nav-link menu-rekapan active" href="laporan.php">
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
                            <h1 class="h3 mb-0 text-white font-weight-bold">Laporan Stok</h1>
                            <p class="text-white-50 mb-0 small">Rekapan lengkap alur keluar masuk barang.</p>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-filter mr-1 text-info"></i> Filter Laporan
                        </div>
                        <div class="card-body">
                            <form method="post" class="form-inline">
                                <label class="mr-2 filter-label">Mulai Tanggal:</label>
                                <input type="date" name="tgl_mulai" class="form-control mr-3" value="<?=$mulai;?>">
                                
                                <label class="mr-2 filter-label">Sampai Tanggal:</label>
                                <input type="date" name="tgl_selesai" class="form-control mr-3" value="<?=$selesai;?>">
                                
                                <button type="submit" name="filter_tgl" class="btn btn-info">
                                    <i class="fas fa-search mr-1"></i> Tampilkan
                                </button>
                                <a href="laporan.php" class="btn btn-light ml-2 text-dark">Reset</a>
                            </form>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table mr-1 text-info"></i> Data Transaksi
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="mauexport" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Nama Barang</th>
                                            <th class="text-center">Jenis</th>
                                            <th class="text-center">Jumlah</th>
                                            <th>Keterangan / Penerima</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($data = mysqli_fetch_array($result)) { 
                                            $tipe = $data['tipe'];
                                            $qty = $data['qty'];
                                            
                                            // Menentukan warna badge
                                            if($tipe == 'Masuk'){
                                                $badge = 'badge-success';
                                                $icon = 'fa-arrow-down';
                                                $warna_badge = 'background-color: #27ae60; color:white;';
                                            } else {
                                                $badge = 'badge-danger';
                                                $icon = 'fa-arrow-up';
                                                $warna_badge = 'background-color: #c0392b; color:white;';
                                            }
                                        ?>
                                        <tr>
                                            <td><?= $data['tanggal']; ?></td>
                                            <td class="font-weight-bold"><?= $data['namabarang']; ?></td>
                                            <td class="text-center">
                                                <span class="badge <?=$badge;?> px-3 py-2 rounded-pill" style="<?=$warna_badge;?>">
                                                    <i class="fas <?=$icon;?> mr-1"></i> <?= $tipe; ?>
                                                </span>
                                            </td>
                                            <td class="text-center font-weight-bold"><?= $qty; ?></td>
                                            <td class="text-white-50"><?= $data['info']; ?></td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> 
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="logoutModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #fff; color: #333;">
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

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>
    
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#mauexport').DataTable( {
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ]
            } );
        } );
    </script>

</body>
</html>