<?php
include 'function.php';
check_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori = $function->real_escape_string($_POST['nama_kategori']);

    $check = $function->query("SELECT id FROM kategori WHERE nama_kategori = '$nama_kategori'");
    if ($check->num_rows > 0) {
        $error = "Nama kategori sudah ada.";
    } else {
        $sql = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";
        if ($function->query($sql) === TRUE) {
            header("Location: kategori.php?pesan=tambah");
            exit();
        } else {
            $error = "Gagal menambahkan data: " . $function->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php make_navbar('kategori'); ?>

<div class="container mt-4" style="max-width: 600px;">
    <h2 class="mb-4">Tambah Data Kategori Baru</h2>
    
    <!-- <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?> -->

    <form method="POST">
        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required>
        </div>
        
        <button type="submit" class="btn btn-success">Simpan Data</button>
        <a href="kategori.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>