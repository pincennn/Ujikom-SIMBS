<?php
include 'function.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $function->real_escape_string($_POST['username']);
    $email = $function->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    if (strlen($password) < 8) {
        $error = "password harus mengandung minimal 8 karakter";
    } else {
        $check_user = $function->query("SELECT id FROM user WHERE username = '$username' OR email = '$email'");
        
        if ($check_user->num_rows > 0) {
            $error = "username atau email sudah terdaftar, gunakan yang lain";
        } else {
            // Hash Password & Insert User
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO user (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
            
            if ($function->query($sql) === TRUE) {
                header("Location: login.php?pesan=registrasi_sukses");
                exit();
            } else {
                $error = "Pendaftaran gagal: " . $function->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { max-width: 450px; margin-top: 50px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; background-color: white; }
    </style>
</head>
<body>
<div class="container">
    <div class="register-container mx-auto">
        <h2 class="text-center mb-4">Daftar Akun Baru</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi (Min. 8 Karakter)</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Daftar</button>
        </form>
        <p class="mt-3 text-center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</div>
</body>
</html>