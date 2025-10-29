<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Forgot Password | Nongkrong Planner</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/forgotPassword.css')); ?>" />
  </head>
  <body>
    <header>
      <h1>Nongkrong Planner</h1>
    </header>

    <main class="reset-container">
      <div class="reset-box">
        <h2>Reset Password</h2>

        <form id="resetForm">
          <input
            type="email"
            id="email"
            placeholder="Masukkan Email Anda"
            required
          />

          <div class="button-group">
            <a href="<?php echo e(url('/login')); ?>" class="cancel-btn">Cancel</a>
            <button type="submit" class="reset-btn">Reset Password</button>
          </div>
        </form>

        <p id="message" class="info"></p>
      </div>
    </main>

    <footer>
      <div class="footer-left">
        <a href="#">About</a>
        <a href="#">Contact</a>
        <a href="#">Terms</a>
        <a href="#">Privacy</a>
      </div>
      <div class="footer-right">
        © 2025 Nongkrong Planner. All rights reserved.
      </div>
    </footer>

    <script>
      const form = document.getElementById("resetForm");
      const message = document.getElementById("message");

      form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const email = document.getElementById("email").value;

        try {
          const res = await fetch("<?php echo e(url('/auth/request-reset')); ?>", {
            method: "POST",
            headers: { 
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>"
            },
            body: JSON.stringify({ email }),
          });

          const data = await res.json();

          if (res.ok) {
            message.style.color = "green";
            message.textContent =
              "Jika email terdaftar, link reset password sudah dikirim!";
          } else {
            message.style.color = "red";
            message.textContent = data.error || "Terjadi kesalahan.";
          }
        } catch (err) {
          message.style.color = "red";
          message.textContent = "Gagal terhubung ke server.";
        }
      });
    </script>
  </body>
</html>