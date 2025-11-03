<?php
session_start();
include 'koneksi.php';

// kalau tombol login ditekan
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE username='$username' AND password=MD5('$password')";
    $result = mysqli_query($koneksi, $query);
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $_SESSION['admin'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard_admin.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}

// jika sudah login, langsung masuk dashboard
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: dashboard_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('assets/img/bnt02.png') no-repeat center center;
      background-size: contain;
      background-attachment: fixed;
      background-color: #000;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-box {
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      padding: 30px 15px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0,0,0,.4);
      width: 280px;
      text-align: center;
      color: #fff;
    }
    .login-box h2 {
      margin-bottom: 25px;
      color: #fff;
      font-weight: bold;
    }
    .input-group {
      position: relative;
      display: flex;
      align-items: center;
      width: 100%;
      margin: 10px 0;
    }
    .input-group input {
      flex: 1;
      padding: 10px;
      padding-right: 40px; /* kasih ruang buat icon */
      border: 1px solid rgba(255,255,255,0.4);
      border-radius: 8px;
      font-size: 14px;
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
      outline: none;
      box-sizing: border-box;
    }
    .input-group input::placeholder {
      color: rgba(255,255,255,0.7);
    }
    .toggle-password {
      position: absolute;
      right: 12px;
      cursor: pointer;
      font-size: 16px;
      color: #ccc;
      user-select: none;
    }
    .btn {
      background: #b30000;
      color: #fff;
      padding: 12px;
      border: none;
      width: 100%;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 10px;
      transition: 0.3s;
    }
    .btn:hover {
      background: #ff0000;
    }
    .error {
      color: #ff6666;
      margin-top: 15px;
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>LOGIN ADMIN</h2>
    <form method="post">
      <div class="input-group">
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="input-group">
        <input type="password" name="password" id="password" placeholder="Password" required>
        <span class="toggle-password" onclick="togglePassword()">👁</span>
      </div>
      <button class="btn" type="submit" name="login">Login</button>
    </form>
    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
  </div>

  <script>
    function togglePassword() {
      const pass = document.getElementById("password");
      pass.type = (pass.type === "password") ? "text" : "password";
    }
  </script>
</body>
</html>
