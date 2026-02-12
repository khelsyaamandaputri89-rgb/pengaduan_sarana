<?php
session_start();
include '../koneksi.php';
$n_lama = $_GET['nis'];
$d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$n_lama'"));

if (isset($_POST['up'])) {
    $n_baru = $_POST['nis']; $k = $_POST['kelas'];
    mysqli_query($conn, "SET foreign_key_checks = 0");
    mysqli_query($conn, "UPDATE siswa SET nis='$n_baru', kelas='$k' WHERE nis='$n_lama'");
    mysqli_query($conn, "SET foreign_key_checks = 1");
    header("location:data_siswa.php");
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <div class="container mt-5"><div class="card mx-auto p-4 shadow-sm" style="max-width: 400px;">
        <h5>Edit Siswa</h5><hr>
        <form method="POST">
            <input type="text" name="nis" class="form-control mb-2" value="<?= $d['nis'] ?>" required>
            <input type="text" name="kelas" class="form-control mb-3" value="<?= $d['kelas'] ?>" required>
            <button type="submit" name="up" class="btn btn-primary w-100">Update</button>
            <a href="data_siswa.php" class="btn btn-link w-100 text-secondary mt-2">Batal</a>
        </form>
    </div></div>
</body>
</html>