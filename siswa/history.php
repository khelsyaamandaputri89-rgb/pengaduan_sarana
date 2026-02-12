<?php
session_start();
include '../koneksi.php';

// Pastikan siswa sudah login
if(!isset($_SESSION['nis'])) { 
    header("location:login_siswa.php"); 
    exit; 
}

$nis = $_SESSION['nis'];

// Query untuk mengambil riwayat laporan milik siswa yang sedang login
// Menggunakan JOIN kategori untuk nama kategori dan LEFT JOIN aspirasi untuk status
$sql = "SELECT i.*, k.ket_kategori, a.status, a.feedback 
        FROM input_aspirasi i 
        JOIN kategori k ON i.id_kategori = k.id_kategori 
        LEFT JOIN aspirasi a ON i.id_pelaporan = a.id_aspirasi 
        WHERE i.nis = '$nis'
        ORDER BY i.id_pelaporan DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pengaduan | Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4 px-4 shadow">
        <div class="container">
            <span class="navbar-brand fw-bold">RIWAYAT PENGADUAN</span>
            <div class="d-flex">
                <a href="form_aspirasi.php" class="btn btn-outline-light btn-sm me-2">Buat Laporan Baru</a>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-primary">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Laporan</th>
                                <th class="text-center">Status</th>
                                <th>Feedback Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) { 
                                    $st = $row['status'] ?? 'Menunggu';
                                    
                                    // Warna badge berdasarkan status
                                    $badge_color = 'secondary';
                                    if($st == 'Proses') $badge_color = 'warning text-dark';
                                    if($st == 'Selesai') $badge_color = 'success';
                            ?>
                            <tr>
                                <td class="ps-3 text-muted small">#<?php echo $row['id_pelaporan']; ?></td>
                                <td><?php echo $row['ket_kategori']; ?></td>
                                <td><?php echo $row['lokasi']; ?></td>
                                <td><?php echo $row['ket']; ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?php echo $badge_color; ?>"><?php echo $st; ?></span>
                                </td>
                                <td class="text-primary fw-bold">
                                    <?php echo ($row['feedback'] != 0) ? "ID: ".$row['feedback'] : "-"; ?>
                                </td>
                            </tr>
                            <?php 
                                } 
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>Anda belum pernah mengirim laporan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <p class="mt-3 small text-muted text-center">* Status akan berubah dari <b>Menunggu</b> ke <b>Proses</b> atau <b>Selesai</b> setelah ditanggapi Admin.</p>
    </div>
</body>
</html>