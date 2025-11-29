<?php
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db = "simbs";

$function = new mysqli($host, $user, $pass, $db);

if ($function->connect_error) {
    die("Koneksi gagal: " . $function->connect_error);
}

session_start();

function make_navbar($active_page) {
    $username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest';
    
    echo '
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">📚 SIMBS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link ' . ($active_page == 'buku' ? 'active' : '') . '" href="index.php">Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link ' . ($active_page == 'kategori' ? 'active' : '') . '" href="kategori.php">Kategori</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <span class="navbar-text me-3 text-white">
                        Hai, <strong>' . $username . '</strong>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    ';
}

function check_login() {
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }
}
?>