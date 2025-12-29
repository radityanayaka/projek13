<?php
session_start();
if (isset($_SESSION['username'])) {
  header("Location: tampilDataMhs.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <title>Login Sistem</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="card">
  <h2>Login Sistem</h2>
    <p>Farrel Raditya N - A12.2024.07192</p>
  <p>Silakan masuk menggunakan akun mahasiswa</p>

  <form method="post">

    <label>NIM</label>
    <input type="text" name="nim" required autofocus>

<label>Password</label>

<div style="position: relative;">
  <input type="password" name="passw" id="password" required>

  <span id="togglePass"
    style="
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 13px;
      color: #4a90e2;
      user-select: none;
    ">
    Show
  </span>
</div>

    <input type="submit" name="login" value="Login">

  </form>
  <script>
  const passInput = document.getElementById("password");
  const toggle = document.getElementById("togglePass");

  toggle.addEventListener("click", () => {
    if (passInput.type === "password") {
      passInput.type = "text";
      toggle.textContent = "Hide";
    } else {
      passInput.type = "password";
      toggle.textContent = "Show";
    }
  });
</script>


  <?php
  if (isset($_POST['login'])) {
    require "koneksi.php";

    $username = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $password = $_POST['passw'];

    $sql = "SELECT * FROM mhs WHERE nim='$username' LIMIT 1";
    $query = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($query) === 1) {
      $data = mysqli_fetch_assoc($query);

      if (password_verify($password, $data['pass'])) {
        $_SESSION['username'] = $data['nim'];
        header("Location: tampilDataMhs.php");
        exit;
      } else {
        echo "<div class='error'>Password salah!</div>";
      }
    } else {
      echo "<div class='error'>NIM tidak ditemukan!</div>";
    }
  }
  ?>
</div>

</body>
</html>
