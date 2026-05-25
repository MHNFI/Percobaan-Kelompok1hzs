<?php
session_start();

// buat login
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
    <title>DAPUR MBG - Data Dapur</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Sedikit custom CSS untuk warna khusus yang tidak ada di Bootstrap bawaan */
        body { font-family: 'Inter', sans-serif; background-color: #f4f7fa; }
        
        /* Warna icon box khusus */
        .icon-box { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; border-radius: 10px; }
        .bg-green-light { background-color: #e6f6ec; color: #00a859; }
        .bg-blue-light { background-color: #e6f0ff; color: #0066ff; }
        .bg-purple-light { background-color: #f3e6ff; color: #9900ff; }
        .nav-link.active-custom { background-color: #e6f6ec !important; color: #00a859 !important; border: 1px solid #bce2ca; }
        .nav-link.hover-custom:hover { background-color: #f0f4f8; }
        .fab { width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; }

        .btn-tambah{
            padding:8px 20px;
            border-radius:6px;
            font-weight:600;
        }
        
        .modal-content{
            border-radius:14px;
            padding:8px 20px;
        }

        .judul-modal{
            font-size:28px;
            font-weight:bold;
            margin-bottom:5px;
        }

        .subjudul-modal{
            color:#6c757d;
            font-size:14px;
            margin-bottom:0;
        }

        .custom-input{
            border-radius:6px;
            padding:8px 20px;
        }

        .custom-select{
            width:220px;
            border-radius:6px;
            padding:8px;
            font-size:14px;
        }

        html, body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>

    <div class="d-flex vh-100 overflow-hidden">
        
    <!-- side bar -->
        <aside class="d-flex flex-column p-3 bg-white border-end" style="width: 280px;">
            
            <div class="card mb-3 shadow-sm border-light rounded-4">
                <div class="card-body py-3">
                    <h5 class="fw-bold mb-0 text-dark">Dapur MBG</h5>
                </div>
            </div>

            <!-- <div class="card mb-4 shadow-sm border-light rounded-4">
                <div class="card-body py-3">
                    <p class="mb-0 fw-semibold" style="color: #00a859; font-size: 0.9rem;">Selamat datang, MH4FI</p>
                </div>
            </div> -->

            <ul class="nav nav-pills flex-column mb-auto gap-2">
                <li class="nav-item">
                    <a href="Dashboard.php" class="nav-link text-secondary border border-light-subtle d-flex align-items-center gap-2 hover-custom rounded-3">
                        <i class='bx bx-grid-alt fs-5'></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="data-dapur.php" class="nav-link active-custom border d-flex align-items-center gap-2 rounded-3">
                        <i class='bx bx-store-alt fs-5'></i> Data Dapur
                    </a>
                </li>
            </ul>

        <!-- logout di sidebar-->
            <ul class="nav flex-column mt-auto pt-3">
                <li class="nav-item">
                    <a href="logout.php" class="nav-link text-danger fw-semibold d-flex align-items-center gap-2" id="btn-logout" onmouseover="this.classList.add('bg-danger', 'bg-opacity-10', 'rounded-3')" onmouseout="this.classList.remove('bg-danger', 'bg-opacity-10', 'rounded-3')">
                        <i class='bx bx-log-out fs-5'></i> Logout
                    </a>
                </li>
            </ul>
        </aside>

        <main class="flex-grow-1 p-4 overflow-auto">
            
            <!-- <div class="row g-4 mb-4">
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
            </div> -->

        <!-- welcome -->
            <div class="card mb-4 shadow-sm border-light rounded-4">
                <div class="card-body py-3">
                    <p class="mb-0 flex-grow-1" style="color: #00a859; font-size: 1rem;">Selamat datang, <?= $_SESSION['username']; ?> </p>
                </div>
            </div>

        <!-- heaader -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Data Dapur</h4>
                        <p class="text-muted mb-0">Kelola seluruh data dapur mitra</p>
                    </div>

                <button class="btn btn-success btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    + Tambah Data
                </button>

                <!-- <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit">
                    Edit
                </button> -->
                </div>

            <!-- search -->
                <div class="d-flex justify-content-between mb-3">
                    <input class="form-control w-50" placeholder="Cari data dapur...">

                <select class="form-select custom-select">
                    <option>Semua Mitra</option>
                    <option>PT Mitra Sejahtera</option>
                    <option>CV Berkah Mandiri</option>
                    <option>PT Makmur Jaya</option>
                </select>
                </div>

            <!-- tabel -->
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted">
                                <th class="fw-semibold border-bottom py-3">Nama Dapur</th>
                                <th class="fw-semibold border-bottom py-3">Alamat</th>
                                <th class="fw-semibold border-bottom py-3">Penanggung Jawab</th>
                                <th class="fw-semibold border-bottom py-3">Kontak</th>
                                <th class="fw-semibold border-bottom py-3">Mitra</th>
                                <th class="fw-semibold border-bottom py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-3 text-dark">Dapur Medan</td>
                                <td class="py-3 text-dark">Jl. Gatot Subroto No. 234, Medan</td>
                                <td class="py-3 text-dark">Rizki Ahmad</td>
                                <td class="py-3 text-dark">081234567895</td>
                                <td class="py-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-semibold">CV MEDAN KERAS</span>
                                </td>
                                <td class="py-3">
                                    <!-- tombol edit -->
                                    <button class="btn btn-sm btn-link text-primary p-0 me-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit">
                                        <i class='bx bxs-pencil fs-5'></i>
                                    </button>

                                    <!-- tombol hapus -->
                                    <button class="btn btn-sm btn-link text-danger p-0"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDelete">
                                        <i class='bx bxs-trash fs-5'></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <p class="text-muted mb-0 small">Menampilkan 1 dari 1 data</p>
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


            <!-- tambah data -->
            <div class="modal fade" id="modalTambah">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow">

                        <div class="modal-header border-0 px-4 pt-4">
                            <div>
                                <h2 class="judul-modal">Tambah Data Dapur Baru</h2>
                                <p class="subjudul-modal">Masukkan informasi dapur yang akan ditambahkan</p>
                            </div>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body px-4">

                            <label class="fw-semibold">Nama Dapur *</label>
                            <input class="form-control custom-input mb-3" placeholder="Contoh: Dapur Jakarta Selatan">

                            <label class="fw-semibold">Alamat *</label>
                            <input class="form-control custom-input mb-3" placeholder="Jl. Contoh No.123">

                            <div class="row">

                                <div class="col-md-6">
                                    <label class="fw-semibold">Penanggung Jawab *</label>
                                    <input class="form-control custom-input mb-3" placeholder="Nama lengkap">
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-semibold">Kontak *</label>
                                    <input class="form-control custom-input mb-3" placeholder="081234567890">
                                </div>

                            </div>

                            <label class="fw-semibold">Mitra *</label>
                            <select class="form-select custom-input">
                                <option>Pilih Mitra</option>
                                <option>PT Mitra Sejahtera</option>
                                <option>CV Berkah Mandiri</option>
                                <option>PT Makmur Jaya</option>
                            </select>

                        </div>

                        <div class="modal-footer border-0 px-4 pb-4">
                            <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-success" data-bs-dismiss="modal">Simpan</button>
                        </div>

                    </div>
                </div>
            </div>
            

            <!-- MODAL EDIT -->
            <div class="modal fade" id="modalEdit">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow">

                        <div class="modal-header border-0 px-4 pt-4">
                            <div>
                                <h2 class="judul-modal">Edit Data Dapur</h2>
                                <p class="subjudul-modal">Perbarui informasi data dapur</p>
                            </div>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body px-4">

                            <label class="fw-semibold">Nama Dapur *</label>
                            <input class="form-control custom-input mb-3" value="Dapur Jakarta Pusat">

                            <label class="fw-semibold">Alamat *</label>
                            <input class="form-control custom-input mb-3" value="Jl. Sudirman No.123">

                            <div class="row">

                                <div class="col-md-6">
                                    <label class="fw-semibold">Penanggung Jawab *</label>
                                    <input class="form-control custom-input mb-3" value="Budi Santoso">
                                </div>

                                <div class="col-md-6">
                                    <label class="fw-semibold">Kontak *</label>
                                    <input class="form-control custom-input mb-3" value="081234567890">
                                </div>

                            </div>

                            <label class="fw-semibold">Mitra *</label>
                            <select class="form-select custom-input">
                                <option>PT Mitra Sejahtera</option>
                                <option>CV Berkah Mandiri</option>
                                <option>PT Makmur Jaya</option>
                            </select>

                        </div>

                        <div class="modal-footer border-0 px-4 pb-4">
                            <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-success" data-bs-dismiss="modal">Update</button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- modal delete -->
            <div class="modal fade" id="modalDelete" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow rounded-4">

                        <div class="modal-header border-0">
                            <h5 class="fw-bold text-danger mb-0">Hapus Data</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <p class="mb-0">
                                Apakah kamu yakin ingin menghapus data ini?
                            </p>
                        </div>

                        <div class="modal-footer border-0">
                            <button class="btn btn-light" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <!-- YES DELETE -->
                            <button class="btn btn-danger">
                                Hapus
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        <!-- footer -->
            <footer class="text-center mt-5 mb-2">
                <p class="text-muted small">© 2026 DAPUR MBG|1HZS.</p>
            </footer>
        </main>
    </div>
    
    <button class="btn btn-dark rounded-circle position-fixed bottom-0 end-0 m-4 shadow fab fs-5 fw-bold text-white border-0">?</button>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
