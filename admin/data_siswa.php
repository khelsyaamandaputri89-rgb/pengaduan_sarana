<?php
session_start();
include '../koneksi.php';
if(!isset($_SESSION['admin'])) { header("location:login_admin.php"); exit; }

if (isset($_GET['hapus'])) {
    $nis = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM siswa WHERE nis='$nis'");
    header("location:data_siswa.php");
}
$res = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nis ASC");
?>
<!DOCTYPE html>
<html>
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-info mb-4 px-4 shadow">
        <a class="navbar-brand fw-bold" href="dashboard.php">KEMBALI</a>
        <a href="tambah_siswa.php" class="btn btn-success btn-sm">+ Tambah Siswa</a>
    </nav>
    <div class="container">
        <h4 class="mb-3">DATA SISWA</h4>
        <div class="card shadow-sm">
            <table class="table table-bordered mb-0">
                <thead class="table-dark"><tr><th>NIS</th><th>Kelas</th><th class="text-center">Aksi</th></tr></thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($res)) { ?>
                    <tr>
                        <td><?= $r['nis'] ?></td><td><?= $r['kelas'] ?></td>
                        <td class="text-center">
                            <a href="edit_siswa.php?nis=<?= $r['nis'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="data_siswa.php?hapus=<?= $r['nis'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>