<!DOCTYPE html>
<html>
<head>
    <title>Login - BPKD</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; height: 100vh; background: #e2e8f0; }
        .login-box { width: 400px; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .login-box h2 { text-align: center; color: #1e3a8a; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>LOGIN</h2>
        <form action="auth/proses_login.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan Username" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan Password" required>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">Masuk</button>
        </form>
    </div>
</body>
</html>