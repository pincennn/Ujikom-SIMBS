<?php
include 'function.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$kategori = [];

if ($id > 0) {
    $result = $function->query("SELECT * FROM kategori WHERE id = $id");
    if ($result->num_rows == 0) {
        die("Data kategori tidak ditemukan.");
    }
    $kategori = $result->fetch_assoc();
} else {
    header("Location: kategori.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_kategori_baru = $function->real_escape_string($_POST['nama_kategori']);

    $check = $function->query("SELECT id FROM kategori WHERE nama_kategori = '$nama_kategori_baru' AND id != $id");
    if ($check->num_rows > 0) {
        $error = "Nama kategori sudah digunakan oleh kategori lain.";
    } else {
        $sql = "UPDATE kategori SET nama_kategori = '$nama_kategori_baru' WHERE id = $id";
        
        if ($function->query($sql) === TRUE) {
            header("Location: kategori.php?pesan=ubah");
            exit();
        } else {
            $error = "Gagal mengubah data: " . $function->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Kategori - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php make_navbar('kategori'); ?>

<div class="container mt-4" style="max-width: 600px;">
    <h2 class="mb-4">Ubah Data Kategori: <?php echo htmlspecialchars($kategori['nama_kategori']); ?></h2>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $kategori['id']; ?>">
        
        <div class="mb-3">
            <label for="nama_kategori" class="form-label">Nama Kategori</label>
            <input type="text" 
                   class="form-control" 
                   id="nama_kategori" 
                   name="nama_kategori" 
                   value="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>" 
                   required>
        </div>
        
        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="kategori.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>