
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAPUR MBG - Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Gaya Dasar & Tema */
        body { font-family: 'Inter', sans-serif; background-color: #f4f7fa; }
        .theme-green { color: #00a859 !important; }
        .bg-theme-green { background-color: #00a859 !important; }
        .border-theme-green { border-color: #00a859 !important; }
        .icon-box { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; border-radius: 10px; }
        .bg-green-light { background-color: #e6f6ec; color: #00a859; }
        .bg-blue-light { background-color: #e6f0ff; color: #0066ff; }
        .bg-purple-light { background-color: #f3e6ff; color: #9900ff; }
        .nav-link.active-custom { background-color: #e6f6ec !important; color: #00a859 !important; border: 1px solid #bce2ca; }
        .nav-link.hover-custom:hover { background-color: #f0f4f8; }
        .fab { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; }
        
        /* Menu Sidebar */
        .nav-link.active-custom { background-color: #e6f6ec !important; color: #00a859 !important; border: 1px solid #bce2ca; }
        .nav-link.hover-custom:hover { background-color: #f0f4f8; }
        
        /* Form Pencarian Khusus */
        .search-pill { border: 1px solid #bce2ca; background-color: #ffffff; }
        .search-pill:focus { box-shadow: 0 0 0 0.25rem rgba(0, 168, 89, 0.25); border-color: #00a859; }

        /* Paginasi Khusus (Kotak Terpisah) */
        .custom-pagination .page-link { 
            border: 1px solid #bce2ca; 
            color: #00a859; 
            border-radius: 6px !important; /* Membuat bentuk kotak sedikit membulat */
            padding: 4px 12px;
        }
        .custom-pagination .page-item.active .page-link {
            background-color: #00a859;
            border-color: #00a859;
            color: white;
        }
        .custom-pagination .page-item { margin: 0 3px; } /* Jarak antar kotak */
    </style>
</head>
<body>

    <div class="d-flex vh-100 overflow-hidden">
    
     <!-- sidebar -->
        <aside class="d-flex flex-column p-3 bg-white border-end" style="width: 280px;">
            
            <div class="card mb-3 shadow-sm border-light rounded-4">
                <div class="card-body py-3">
                    <h5 class="fw-bold mb-0 text-dark">Dapur MBG</h5>
                </div>
            </div>

            <!-- <div class="card mb-4 shadow-sm border-light rounded-4">
                <div class="card-body py-3">
                    <p class="mb-0 fw-semibold theme-green" style="font-size: 0.9rem;">Selamat datang, <?= $_SESSION['username']; ?> </p>
                </div>
            </div> -->

            <ul class="nav nav-pills flex-column mb-auto gap-2">
                <li class="nav-item">
                    <a href="Dashboard.php" class="nav-link active-custom border d-flex align-items-center gap-2 rounded-3">
                        <i class='bx bx-grid-alt fs-5'></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="data-dapur.php" class="nav-link text-secondary border border-light-subtle d-flex align-items-center gap-2 hover-custom rounded-3">
                        <i class='bx bx-store-alt fs-5'></i> Data Dapur
                    </a>
                </li>
            </ul>

<!-- logout -->
            <ul class="nav flex-column mt-auto pt-3">
                <li class="nav-item">
                    <a href="logout.php" class="nav-link text-danger fw-semibold d-flex align-items-center gap-2" onmouseover="this.classList.add('bg-danger', 'bg-opacity-10', 'rounded-3')" onmouseout="this.classList.remove('bg-danger', 'bg-opacity-10', 'rounded-3')">
                        <i class='bx bx-log-out fs-5'></i> Logout
                    </a>
                </li>
            </ul>
        </aside>      

        <main class="flex-grow-1 p-4 overflow-auto">    

        <!-- welcome -->
            <div class="card mb-4 shadow-sm border-light rounded-4">
                <div class="card-body py-3">
                    <p class="mb-0 flex-grow-1 theme-green" style="font-size: 1rem;">Selamat datang, <?= $_SESSION['username']; ?> </p>
                </div>
            </div>  
        
        <!-- card -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-2">
                        <div class="card-body">
                            <div class="icon-box bg-green-light mb-3"><i class='bx bx-store'></i></div>
                            <p class="text-muted mb-1 fs-6">Total Dapur</p>
                            <h3 class="fw-bold mb-0 text-dark">1</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-2">
                        <div class="card-body">
                            <div class="icon-box bg-blue-light mb-3"><i class='bx bx-buildings'></i></div>
                            <p class="text-muted mb-1 fs-6">Mitra</p>
                            <h3 class="fw-bold mb-0 text-dark">1</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-2">
                        <div class="card-body">
                            <div class="icon-box bg-purple-light mb-3"><i class='bx bx-user-circle'></i></div>
                            <p class="text-muted mb-1 fs-6">Penanggung Jawab</p>
                            <h3 class="fw-bold mb-0 text-dark">1</h3>
                        </div>
                    </div>
                </div>
            </div>
        
        <main class="flex-grow-1 overflow-auto">
        
        <!-- card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                
                <div class="mb-4">
                    <h2 class="fw-bold text-dark mb-1">Data dapur</h2>
                    <p class="text-muted mb-0">Kelola seluruh data dapur mitra</p>
                </div>

            <!-- search -->
                <div class="mb-4">
                    <input type="text" class="form-control rounded-pill px-4 py-2 search-pill shadow-sm" placeholder="Cari nama dapur, alamat, penanggung jawab...">
                </div>

            <!-- tabel -->
                <div class="table-responsive mb-4">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted">
                                <th class="fw-semibold border-bottom py-3">Nama Dapur</th>
                                <th class="fw-semibold border-bottom py-3">Alamat</th>
                                <th class="fw-semibold border-bottom py-3">Penanggung Jawab</th>
                                <th class="fw-semibold border-bottom py-3">Kontak</th>
                                <th class="fw-semibold border-bottom py-3">Mitra</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-3 text-dark">Dapur Medan</td>
                                <td class="py-3 text-dark">Jl. Gatot Subroto No. 234, Medan</td>
                                <td class="py-3 text-dark">Rizki Ahmad</td>
                                <td class="py-3 text-dark">081234567895</td>
                                <td class="py-3 text-dark">CV Medan Keras</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-auto">
                    <p class="text-muted small mb-0">Menampilkan <b>6</b> dari <b>6</b> data</p>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item"><a class="page-link text-dark" href="#"><i class='bx bx-chevron-left'></i></a></li>
                            <li class="page-item active"><a class="page-link bg-success border-success" href="#">1</a></li>
                            <li class="page-item"><a class="page-link text-dark" href="#">2</a></li>
                            <li class="page-item"><a class="page-link text-dark" href="#"><i class='bx bx-chevron-right'></i></a></li>
                        </ul>
                    </nav>
                </div>

            </div>

        <!-- footer -->
            <footer class="text-center mt-5 mb-2">
                <p class="text-muted small">© 2026 DAPUR MBG|1HZS.</p>
            </footer>
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>