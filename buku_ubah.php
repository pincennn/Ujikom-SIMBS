<?php
include 'function.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$buku = [];

$kategori_result = $function->query("SELECT id, nama_kategori FROM kategori ORDER BY nama_kategori ASC");

if ($id > 0) {
    $result = $function->query("SELECT * FROM buku WHERE id = $id");
    if ($result->num_rows == 0) {
        die("Data buku tidak ditemukan.");
    }           
    $buku = $result->fetch_assoc();
} else {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $function->real_escape_string($_POST['judul']);
    $penulis = $function->real_escape_string($_POST['penulis']);
    $id_kategori = (int)$_POST['id_kategori'];
    $tahun_terbit = (int)$_POST['tahun_terbit'];
    $stok = (int)$_POST['stok'];
    $gambar = $_POST['gambar'];
    
    $sql = "UPDATE buku SET 
                judul = '$judul', 
                penulis = '$penulis', 
                id_kategori = $id_kategori,
                tahun_terbit = $tahun_terbit, 
                stok = $stok,
                gambar = '$gambar'
            WHERE id = $id";
            
    if ($function->query($sql) === TRUE) {
        header("Location: index.php?pesan=ubah");
        exit();
    } else {
        $error = "Gagal mengubah data: " . $function->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Buku - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php make_navbar('buku'); ?>

<div class="container mt-4" style="max-width: 600px;">
    <h2 class="mb-4">Ubah Data Buku: <?php echo htmlspecialchars($buku['judul']); ?></h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $buku['id']; ?>">
        
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Buku</label>
            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo htmlspecialchars($buku['judul']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" class="form-control" id="penulis" name="penulis" value="<?php echo htmlspecialchars($buku['penulis']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="id_kategori" class="form-label">Kategori</label>
            <select class="form-select" id="id_kategori" name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while($kat = $kategori_result->fetch_assoc()): ?>
                    <option value="<?php echo $kat['id']; ?>" 
                            <?php echo ($buku['id_kategori'] == $kat['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
            <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" value="<?php echo $buku['tahun_terbit']; ?>" min="1900" max="<?php echo date('Y'); ?>" required>
        </div>
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" value="<?php echo $buku['stok']; ?>" min="0" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" class="form-control" name="gambar" id="gambar" required>
        </div>
        
        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>