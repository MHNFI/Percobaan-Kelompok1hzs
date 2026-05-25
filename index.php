<!-- buat masuk login -->
<!-- <?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<div class="bg-white shadow-sm py-3 px-4 d-flex justify-content-between align-items-center">

    <div>
        <h4 class="fw-bold mb-0">Dashboard MBG</h4>
        <small class="text-secondary">Sistem Informasi Dapur Mitra</small>
    </div>

    <div class="d-flex align-items-center gap-3">

        <div class="text-end">
            <h6 class="mb-0 fw-bold">
                <?php echo $_SESSION['username']; ?>
            </h6>
            <small class="text-secondary">Administrator</small>
        </div>

        <!-- <a href="logout.php" class="btn btn-danger btn-sm">Logout</a> -->


    </div>

</div>

<!-- BUTTON SECTION -->
<div class="container mt-5 d-flex gap-3">

    <button class="btn btn-success btn-tambah" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah Data
    </button>

    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit">
        Edit
    </button>

    <select class="form-select custom-select">
        <option>Semua Mitra</option>
        <option>PT Mitra Sejahtera</option>
        <option>CV Berkah Mandiri</option>
        <option>PT Makmur Jaya</option>
    </select>

</div>

<!-- MODAL TAMBAH -->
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

<footer class="mt-5 py-4 bg-white border-top">

    <div class="container d-flex justify-content-start">

        <a href="logout.php" class="btn btn-outline-danger btn-sm">
            Logout
        </a>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
