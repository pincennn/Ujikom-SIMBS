<?php
include 'function.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $sql = "DELETE FROM kategori WHERE id = $id";
    if ($function->query($sql) === TRUE) {
        header("Location: kategori.php?pesan=hapus");
    } else {
        header("Location: kategori.php?pesan=error_hapus"); 
    }
} else {
    header("Location: kategori.php");
}
exit();
?>