<?php
include 'function.php';
check_login(); 

$batas = 5; 
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$halaman_awal = ($halaman > 1) ? ($halaman * $batas) - $batas : 0;
$keyword = isset($_GET['search']) ? $function->real_escape_string($_GET['search']) : '';

$where_clause = '';
if (!empty($keyword)) {
    $where_clause = "WHERE nama_kategori LIKE '%$keyword%'";
}

$data_semua = $function->query("SELECT id FROM kategori $where_clause");
$jumlah_data = $data_semua->num_rows;
$total_halaman = ceil($jumlah_data / $batas);

$query_kategori = "SELECT * FROM kategori $where_clause 
                   ORDER BY tanggal_input DESC 
                   LIMIT $halaman_awal, $batas";
$data_kategori = $function->query($query_kategori);

$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php make_navbar('kategori'); ?>

<div class="container mt-4">
    <h2 class="mb-4">Data Kategori Buku</h2>
    
    <?php if ($pesan == 'tambah'): ?>
        <div class="alert alert-success">Data kategori berhasil ditambahkan!</div>
    <?php elseif ($pesan == 'ubah'): ?>
        <div class="alert alert-info">Data kategori berhasil diubah!</div>
    <?php elseif ($pesan == 'hapus'): ?>
        <div class="alert alert-danger">Data kategori berhasil dihapus!</div>
    <?php endif; ?>

    <div class="d-flex justify-content-between mb-3">
        <a href="kategori_tambah.php" class="btn btn-primary">Tambah Kategori</a>
        
        <form method="GET" class="d-flex">
            <input type="text" name="search" class="form-control me-2" placeholder="Cari Kategori..." value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit" class="btn btn-info">Cari</button>
            <?php if (!empty($keyword)): ?>
            <a href="kategori.php" class="btn btn-secondary ms-2">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Id Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $nomor = $halaman_awal + 1;
                while($kategori = $data_kategori->fetch_assoc()):
                ?>
                    <tr>
                        <td><?php echo $nomor++; ?></td>
                        <td><?php echo $kategori['id']; ?></td>
                        <td><?php echo htmlspecialchars($kategori['nama_kategori']); ?></td>
                        <td><?php echo date('d M Y H:i:s', strtotime($kategori['tanggal_input'])); ?></td>
                        <td>
                            <a href="kategori_ubah.php?id=<?php echo $kategori['id']; ?>" class="btn btn-warning btn-sm">Ubah</a>
                            <a href="kategori_hapus.php?id=<?php echo $kategori['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Yakin hapus kategori <?php echo addslashes($kategori['nama_kategori']); ?>?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($jumlah_data == 0 && empty($keyword)): ?>
                    <tr><td colspan="5" class="text-center">Tidak ada data kategori.</td></tr>
                <?php elseif($jumlah_data == 0 && !empty($keyword)): ?>
                    <tr><td colspan="5" class="text-center">Tidak ditemukan data kategori dengan kata kunci "<?php echo htmlspecialchars($keyword); ?>".</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <nav>
        <ul class="pagination justify-content-center">
            <?php for($x=1; $x<=$total_halaman; $x++): ?>
            <li class="page-item <?php echo ($halaman == $x) ? 'active' : ''; ?>">
                <a class="page-link" href="?halaman=<?php echo $x . (!empty($keyword) ? '&search=' . urlencode($keyword) : ''); ?>"><?php echo $x; ?></a>
            </li>
            <?php endfor; ?>
        </ul>
    </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>