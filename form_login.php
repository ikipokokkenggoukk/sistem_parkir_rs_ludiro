<?php
$loginGagal = isset($_GET['gagal']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Parkir RS Ludiro</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/home.css">
</head>
<body class="home-page">
    <header class="home-header">
        <a class="home-brand" href="index.php">Parkir RS Ludiro</a>
        <nav class="home-nav" aria-label="Navigasi utama">
            <a class="home-nav-link" href="index.php">Beranda</a>
            <a class="home-nav-link" href="form_login.php">Login</a>
        </nav>
    </header>
    <main class="home-content">
        <section class="login-panel">
            <h1>Login Pengelola</h1>
            <p class="login-intro">Masuk menggunakan akun yang telah terdaftar.</p>
            <form method="post" action="loginexe.php">
                <div class="form-field">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" required autocomplete="username">
                </div>
                <div class="form-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
                <div class="form-field">
                    <label for="role">Peran akun</label>
                    <select id="role" name="role" required>
                        <option value="admin">Admin</option>
                        <option value="petugas">Petugas</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Masuk</button>
                </div>
            </form>
        </section>
    </main>
    <?php if ($loginGagal): ?>
        <script>alert('Login gagal. Periksa kembali username, password, dan peran akun.');</script>
    <?php endif; ?>
</body>
</html>
