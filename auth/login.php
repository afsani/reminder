<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login HIPERCARE</title>

  <!-- CSS -->
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/style.css">

  <!-- ICON -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>

<body>

<div class="login-wrapper">

  <!-- LEFT -->
  <div class="login-left">
    <img src="../assets/logo.png" alt="HIPERCARE">

    <h3>HIPERCARE</h3>

    <p>
      Reminder Pemeriksaan Rutin <br>
      Pasien Hipertensi di Kota Bekasi
    </p>
  </div>

  <!-- RIGHT -->
  <div class="login-right">

    <div class="login-box">

      <h4>Selamat Datang</h4>
      <small>Silahkan login untuk masuk ke sistem</small>

      <form action="proses_login.php" method="post">

        <div class="form-group">
          <label>Pilih Role</label>

          <select name="role" class="form-control" required>
            <option value="">-- Pilih Role --</option>
            <option value="puskesmas">Puskesmas</option>
            <option value="dinaskesehatan">Dinas Kesehatan</option>
          </select>
        </div>

        <div class="form-group">
          <label>Username</label>

          <input 
            type="text"
            name="user"
            class="form-control"
            placeholder="Masukkan username"
            required
          >
        </div>

        <div class="form-group">
          <label>Password</label>

          <div class="password-wrapper">

            <input
              type="password"
              id="password"
              name="pass"
              class="form-control"
              placeholder="Masukkan password"
              required
            >

            <i class="fa fa-eye" id="togglePassword"></i>

          </div>
        </div>

        <button type="submit" class="btn-login">
          Masuk
        </button>

        <div class="register-link">
          Belum punya akun?
          <a href="../auth/proses_daftar.php">Daftar</a>
        </div>

      </form>

    </div>

  </div>

</div>

<script>
  const toggle = document.getElementById("togglePassword");
  const password = document.getElementById("password");

  toggle.addEventListener("click", function () {

    password.type =
      password.type === "password"
      ? "text"
      : "password";

    this.classList.toggle("fa-eye-slash");

  });
</script>

</body>
</html>