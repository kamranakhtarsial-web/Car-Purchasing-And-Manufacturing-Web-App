<?php require_once('../config.php') ?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once('inc/header.php') ?>
<body class="hold-transition login-page">
  <script>
    start_loader();
  </script>
  <style>
    body.login-page{
      background: radial-gradient(circle at 20% 20%, rgba(217, 119, 6, 0.22), transparent 45%),
                  linear-gradient(135deg, #0F172A 0%, #1E293B 60%, #0F172A 100%) !important;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .login-shell {
      width: 100%;
      max-width: 440px;
    }
    .login-brand {
      text-align: center;
      color: #FFFFFF;
      margin-bottom: 24px;
    }
    .login-brand-badge {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: linear-gradient(135deg, #D97706, #F59E0B);
      color: #0F172A;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 12px;
      box-shadow: 0 12px 26px rgba(217, 119, 6, 0.35);
    }
    .login-brand h1 {
      font-size: 1.55rem;
      font-weight: 800;
      margin-bottom: 4px;
    }
    .login-brand p {
      color: #94A3B8;
      font-size: 0.9rem;
      margin: 0;
    }
    .login-card {
      background: #FFFFFF;
      border-radius: 16px !important;
      box-shadow: 0 24px 55px rgba(0, 0, 0, 0.38);
      border: 1px solid rgba(255, 255, 255, 0.12);
      overflow: hidden;
    }
    .login-card .card-body {
      padding: 28px;
    }
    .btn-amber-login {
      background: linear-gradient(135deg, #D97706, #F59E0B);
      color: #0F172A;
      font-weight: 700;
      border: none;
      border-radius: 10px;
      padding: 10px 18px;
    }
    .btn-amber-login:hover {
      background: linear-gradient(135deg, #B45309, #D97706);
      color: #FFFFFF;
    }
  </style>
  <div class="login-shell">
    <div class="login-brand">
      <div class="login-brand-badge"><i class="fas fa-car-side"></i></div>
      <h1><?php echo $_settings->info('short_name') ?: 'AutoHub ADMS' ?></h1>
      <p><?php echo $_settings->info('name') ?></p>
    </div>
    <div class="card login-card">
      <div class="card-body">
        <p class="login-box-msg font-weight-bold text-dark">Sign in to Dealership Console</p>
        <form id="login-frm" action="" method="post">
          <div class="input-group mb-3">
            <input type="text" class="form-control" name="username" autofocus placeholder="Username" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-user"></span></div>
            </div>
          </div>
          <div class="input-group mb-4">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-lock"></span></div>
            </div>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <a href="http://localhost/cars/index.php" class="text-muted small"><i class="fas fa-arrow-left mr-1"></i> Back to Showroom</a>
            <button type="submit" class="btn btn-amber-login px-4">Sign In</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="<?php echo base_url ?>plugins/jquery/jquery.min.js"></script>
  <script src="<?php echo base_url ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url ?>dist/js/adminlte.min.js"></script>
  <script>
    $(document).ready(function(){
      end_loader();
    });
  </script>
</body>
</html>
