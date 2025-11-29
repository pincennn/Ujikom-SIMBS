<?php
include 'function.php';
check_login(); 

$batas = 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$keyword = isset($_GET['search']) ? $function->real_escape_string($_GET['search']) : '';

$where_clause = '';
$search_param = '';

if (!empty($keyword)) {
   $where_clause = "WHERE b.judul LIKE '%$keyword%' OR b.penulis LIKE '%$keyword%' OR k.nama_kategori LIKE '%$keyword%'";
   $search_param = '&search=' . urlencode($keyword);
}
$query_count = "SELECT b.id 
                FROM buku b 
                LEFT JOIN kategori k ON b.id_kategori = k.id 
                $where_clause";

$data_semua = $function->query($query_count);
$jumlah_data = $data_semua->num_rows;
$total_halaman = ceil($jumlah_data / $batas);

$query_buku = "SELECT b.*, k.nama_kategori 
                FROM buku b 
                LEFT JOIN kategori k ON b.id_kategori = k.id 
                $where_clause
                ORDER BY b.tanggal_input DESC 
                LIMIT $halaman_awal, $batas"; 
$data_buku = $function->query($query_buku);

$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
$base_path_gambar = isset($base_path_gambar) ? $base_path_gambar : 'uploads/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .gambar-buku {
            width: 70px; 
            height: auto;
            max-height: 100px; 
            object-fit: contain; 
        }
    </style>
</head>
<body>
<?php make_navbar('buku'); ?>

<div class="container mt-4">
    <h2 class="mb-4">Data Buku</h2>
    
    <?php if ($pesan == 'tambah'): ?>
        <div class="alert alert-success">Data buku berhasil ditambahkan!</div>
    <?php elseif ($pesan == 'ubah'): ?>
        <div class="alert alert-info">Data buku berhasil diubah!</div>
    <?php elseif ($pesan == 'hapus'): ?>
        <div class="alert alert-danger">Data buku berhasil dihapus!</div>
    <?php endif; ?>

    <div class="d-flex justify-content-between mb-3">
        <a href="buku_tambah.php" class="btn btn-primary">Tambah Data Buku</a>
        
        <form method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Cari Data Buku..." value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit" class="btn btn-info">Cari</button>
            <?php if (!empty($keyword)): ?>
            <a href="index.php" class="btn btn-secondary ms-2">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Id buku</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Tanggal Input</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $nomor = $halaman_awal + 1;
                while($buku = $data_buku->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $nomor++; ?></td>
                        <td><?php echo $buku['id']; ?></td>
                        <td><?php echo htmlspecialchars($buku['judul']); ?></td>
                        <td><?php echo htmlspecialchars($buku['penulis']); ?></td>
                        <td><?php echo htmlspecialchars($buku['nama_kategori'] ?? 'Tidak Berkategori'); ?></td>
                        <td><?php echo $buku['stok']; ?></td>
                        <td><?php echo date('d M Y H:i:s', strtotime($buku['tanggal_input'])); ?></td>
                        <td><?php if (!empty($buku['gambar'])): ?>
                            <img src="<?php echo $base_path_gambar . htmlspecialchars($buku['gambar']); ?>" 
                                alt="Gambar Buku <?php echo htmlspecialchars($buku['gambar']); ?>" 
                                class="gambar-buku img-thumbnail">
                            <?php else: ?>
                                Tidak ada
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="buku_ubah.php?id=<?php echo $buku['id']; ?>" class="btn btn-warning btn-sm">Ubah</a>
                            <a href="buku_hapus.php?id=<?php echo $buku['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Yakin hapus buku <?php echo addslashes($buku['gambar']); ?>?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($jumlah_data == 0): ?>
                    <tr><td colspan="9" class="text-center">Tidak ada data buku.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <nav>
        <ul class="pagination justify-content-center">
            <?php for($x=1; $x<=$total_halaman; $x++): ?>
            <li class="page-item <?php echo ($halaman == $x) ? 'active' : ''; ?>">
                <a class="page-link" href="?halaman=<?php echo $x ?>"><?php echo $x; ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>