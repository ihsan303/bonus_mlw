<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Halaman Register — Bootstrap</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg,#f8fafc, #dbeafe);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    .card-register {
      max-width: 480px;
      width: 100%;
      border-radius: 14px;
      border: 0;
      box-shadow: 0 10px 30px rgba(20,20,50,0.08);
    }
    .form-logo {
      width: 56px;
      height: 56px;
      border-radius: 10px;
      display: inline-grid;
      place-items: center;
      font-weight: 700;
      background: linear-gradient(135deg,#06b6d4,#6366f1);
      color: white;
    }
  </style>
</head>
<body>
  <main class="container py-5">
    <div class="card card-register mx-auto">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <div class="form-logo mb-3">RG</div>
          <h4 class="card-title mb-0">Buat Akun Baru</h4>
          <p class="text-muted small">Lengkapi informasi di bawah untuk mendaftar</p>
        </div>

        <!-- FORM REGISTER -->
        <form id="registerForm" class="needs-validation" novalidate>

          <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Nama Anda" required>
            <div class="invalid-feedback">Nama tidak boleh kosong.</div>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="username" required>
            <div class="invalid-feedback">Masukkan email yang valid.</div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
            <div class="invalid-feedback">Kata sandi minimal 6 karakter.</div>
          </div>

          <div class="mb-3">
            <label for="confirm_password" class="form-label">Konfirmasi Kata Sandi</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Ulangi kata sandi" minlength="6" required>
            <div class="invalid-feedback">Konfirmasi kata sandi tidak cocok.</div>
          </div>

          <div class="d-grid mb-3">
            <button class="btn btn-primary btn-lg" type="submit">Daftar</button>
          </div>

          <div class="text-center">
            <small class="text-muted">Sudah punya akun? <a href="login.html">Masuk</a></small>
          </div>

        </form>
      </div>
    </div>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Validasi submit
    (function () {
      const form = document.getElementById('registerForm');
      const pass = document.getElementById('password');
      const confirm = document.getElementById('confirm_password');

      form.addEventListener('submit', function (event) {
        // Cek password cocok
        if (pass.value !== confirm.value) {
          confirm.setCustomValidity('Mismatch');
        } else {
          confirm.setCustomValidity('');
        }

        if (!form.checkValidity()) {
          event.preventDefault();
          event.stopPropagation();
        } else {
          event.preventDefault();

          // KIRIM DATA — ganti endpoint sesuai backend Anda
          const data = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            password: document.getElementById('password').value
          };

          console.log