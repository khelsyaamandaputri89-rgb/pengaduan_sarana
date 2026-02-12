<?php
session_start();
include '../koneksi.php';
if(!isset($_SESSION['nis'])) header("location:login_siswa.php");
$nis = $_SESSION['nis'];

if (isset($_POST['sub'])) {
    $id = rand(100, 999);
    $kat = $_POST['kat']; $lok = $_POST['lok']; $ket = $_POST['ket'];
    mysqli_query($conn, "INSERT INTO input_aspirasi VALUES ('$id', '$nis', '$kat', '$lok', '$ket')");
    mysqli_query($conn, "INSERT INTO aspirasi (id_aspirasi, status, id_kategori, feedback) VALUES ('$id', 'Menunggu', '$kat', 0)");
    header("location:history.php");
}
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary px-4 mb-4 shadow"><span class="navbar-brand">PENGADUAN</span><a href="../logout.php" class="btn btn-danger btn-sm">Logout</a></nav>
    <div class="container" style="max-width: 600px;">
        <div class="card p-4 shadow-sm">
            <h5>Form Pengaduan</h5><hr>
            <form method="POST">
                <select name="kat" class="form-select mb-2">
                    <?php $k = mysqli_query($conn, "SELECT * FROM kategori");
                    while($rk = mysqli_fetch_assoc($k)) echo "<option value='".$rk['id_kategori']."'>".$rk['ket_kategori']."</option>"; ?>
                </select>
                <input type="text" name="lok" class="form-control mb-2" placeholder="Lokasi" required>
                <textarea name="ket" class="form-control mb-3" placeholder="Keterangan Laporan" required></textarea>
                <button type="submit" name="sub" class="btn btn-primary w-100">Kirim</button>
                <a href="history.php" class="btn btn-outline-secondary w-100 mt-2">Riwayat</a>
            </form>
        </div>
    </div>
</body>
</html>