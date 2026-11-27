<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Parkir</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="stylesheet" href="style/login.css">
</head>
<body class="login-page">
    <main class="login-box">
        <a class="back-link" href="index.php">← Kembali</a>
        <span class="welcome-label">SISTEM PARKIR</span>
        <p class="login-intro">Login untuk melanjutkan.</p>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid'): ?>
            <p class="login-error" role="alert">Username, password, atau level akun tidak sesuai.</p>
        <?php endif; ?>
        <form name="f_login" method="post" action="admin/loginexe.php">
            <div class="form-field">
                <label for="username">Username</label>
                <input id="username" type="text" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Masukkan password" required>
            </div>
            <div class="form-field">
                <label for="level">Level akun</label>
                <select id="level" name="level">
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div class="form-actions">
                <input type="reset" value="Batal" class="btn-reset">
                <input type="submit" value="Login" name="login" class="btn-submit">
            </div>
        </form>
    </main>
</body>
</html>