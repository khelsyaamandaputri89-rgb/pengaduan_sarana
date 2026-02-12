<?php
session_start();
include '../koneksi.php';

// Proteksi halaman admin
if(!isset($_SESSION['admin'])) { 
    header("location:login_admin.php"); 
    exit; 
}

// Ambil ID pelaporan dari URL
$id = $_GET['id'];

// Query untuk menampilkan detail laporan yang akan ditanggapi
$query = mysqli_query($conn, "SELECT i.*, k.ket_kategori, a.status, a.feedback 
                              FROM input_aspirasi i 
                              JOIN kategori k ON i.id_kategori = k.id_kategori
                              LEFT JOIN aspirasi a ON i.id_pelaporan = a.id_aspirasi 
                              WHERE i.id_pelaporan = '$id'");
$data = mysqli_fetch_assoc($query);

// Proses simpan tanggapan
if (isset($_POST['simpan'])) {
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];

    // Cek apakah data sudah ada di tabel aspirasi
    $cek = mysqli_query($conn, "SELECT * FROM aspirasi WHERE id_aspirasi = '$id'");
    
    if (mysqli_num_rows($cek) > 0) {
        // Jika sudah ada, lakukan UPDATE
        $update = mysqli_query($conn, "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_aspirasi='$id'");
    } else {
        // Jika belum ada (masih NULL), lakukan INSERT
        $id_kat = $data['id_kategori'];
        $update = mysqli_query($conn, "INSERT INTO aspirasi (id_aspirasi, status, id_kategori, feedback) 
                                       VALUES ('$id', '$status', '$id_kat', '$feedback')");
    }

    if ($update) {
        echo "<script>alert('Tanggapan berhasil disimpan!'); window.location='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tanggapi Aspirasi | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Form Tanggapan Admin</h5>
                    </div>
                    <div class="card-body p-4">
                        <table class="table table-sm table-borderless mb-4">
                            <tr><td width="30%">ID Laporan</td><td>: <b>#<?php echo $id; ?></b></td></tr>
                            <tr><td>Pelapor (NIS)</td><td>: <?php echo $data['nis']; ?></td></tr>
                            <tr><td>Kategori</td><td>: <?php echo $data['ket_kategori']; ?></td></tr>
                            <tr><td>Lokasi</td><td>: <?php echo $data['lokasi']; ?></td></tr>
                            <tr><td>Isi Laporan</td><td>: <i>"<?php echo $data['ket']; ?>"</i></td></tr>
                        </table>
                        
                        <hr>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Ubah Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Menunggu" <?php if($data['status'] == 'Menunggu') echo 'selected'; ?>>Menunggu</option>
                                    <option value="Proses" <?php if($data['status'] == 'Proses') echo 'selected'; ?>>Proses (Sedang Dikerjakan)</option>
                                    <option value="Selesai" <?php if($data['status'] == 'Selesai') echo 'selected'; ?>>Selesai (Sudah Tuntas)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Feedback (ID Tanggapan)</label>
                                <input type="number" name="feedback" class="form-control" 
                                       placeholder="Masukkan angka tanggapan" 
                                       value="<?php echo $data['feedback'] ?? ''; ?>" required>
                                <div class="form-text">Masukkan kode angka sebagai referensi tindak lanjut.</div>
                            </div>
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="simpan" class="btn btn-primary">Simpan Tanggapan</button>
                                <a href="dashboard.php" class="btn btn-outline-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>