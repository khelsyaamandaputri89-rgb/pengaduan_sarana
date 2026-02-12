<?php
session_start();
include '../koneksi.php';

// Proteksi halaman: Hanya admin yang bisa akses
if(!isset($_SESSION['admin'])) { 
    header("location:login_admin.php"); 
    exit; 
}

if (isset($_POST['simpan'])) {
    $nis   = mysqli_real_escape_string($conn, $_POST['nis']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

    // 1. Cek apakah NIS sudah terdaftar sebelumnya
    $cek_siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis'");
    
    if (mysqli_num_rows($cek_siswa) > 0) {
        $error = "Gagal! NIS $nis sudah terdaftar di sistem.";
    } else {
        // 2. Insert data ke tabel siswa
        $query = mysqli_query($conn, "INSERT INTO siswa (nis, kelas) VALUES ('$nis', '$kelas')");
        
        if ($query) {
            echo "<script>
                alert('Siswa berhasil ditambahkan!');
                window.location='data_siswa.php';
            </script>";
        } else {
            $error = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Tambah Data Siswa</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger small"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">NIS (Nomor Induk Siswa)</label>
                                <input type="text" name="nis" class="form-control" placeholder="Masukkan 7-10 digit NIS" required>
                                <div class="form-text">NIS akan digunakan siswa untuk login.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kelas</label>
                                <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" required>
                            </div>
                            <hr>
                            <div class="d-grid gap-2">
                                <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
                                <a href="data_siswa.php" class="btn btn-outline-secondary">Batal / Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>