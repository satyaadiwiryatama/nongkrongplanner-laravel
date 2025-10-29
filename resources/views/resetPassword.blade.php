<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reset Password | Nongkrong Planner</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/forgotPassword.css')); ?>" />
  </head>
  <body>
    <header>
      <h1>Nongkrong Planner</h1>
    </header>

    <main class="reset-container">
      <div class="reset-box">
        <h2>Reset Password</h2>
        <form method="POST" action="<?php echo e(url('/password/reset')); ?>">
          <?php echo csrf_field(); ?>
          <input type="text" name="email" placeholder="Email/Phone Number" required />
          <div class="button-group">
            <a href="<?php echo e(url('/login')); ?>" class="cancel-btn">Cancel</a>
            <button type="submit" class="reset-btn">Reset Password</button>
          </div>
        </form>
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
  </body>
</html>