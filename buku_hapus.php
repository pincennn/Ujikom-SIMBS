<?php
include 'function.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Perintah DELETE
    $sql = "DELETE FROM buku WHERE id = $id";
    if ($function->query($sql) === TRUE) {
        header("Location: index.php?pesan=hapus");
    } else {
        header("Location: index.php?pesan=error_hapus");
    }
} else {
    header("Location: index.php");
}
exit();
?>