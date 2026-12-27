@verbatim
<!doctype html>
<html lang="en">
<head>
<link rel="icon" type="image/png" href="/assets/images/brand/favicon.png">




<meta charset="utf-8">
<title>Sign in · ST G-ERP</title>
<link href="/assets/vendor/bootstrap/bootstrap-grid.min.css" rel="stylesheet"/>
<link href="/assets/vendor/bootstrap/bootstrap-utilities.min.css" rel="stylesheet"/>
<link rel="stylesheet" href="/assets/css/app.css">
<link rel="stylesheet" href="/assets/css/report-premium.css">
<link rel="stylesheet" href="/assets/css/premium-ui.css">
<link rel="stylesheet" href="/assets/css/apple.css">
<link rel="stylesheet" href="/assets/css/studio.css">
<link rel="stylesheet" href="/assets/css/copyright-footer.css">
<meta name="viewport" content="width=device-width, initial-scale=1"/>
<link href="/assets/css/responsive.css" rel="stylesheet"/>
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="lg-logo"><img src="/assets/images/brand/logo.png" alt="ST G-ERP"></div>
    
    <div class="login-prod">ST G-ERP</div>
    <h2>ST G-ERP</h2>
    <p class="sub">Garments ERP</p>
    
      
    
    <form method="post">
@endverbatim
      @csrf
      @error('username') <p role="alert" style="color:#b91c1c">{{ $message }}</p> @enderror
@verbatim
      <label>Username or Gmail</label>
      <input name="username" type="text" autofocus autocomplete="username" placeholder="admin or admin@gmail.com" required>
      <label>Password</label>
      <input name="password" type="password" autocomplete="current-password" placeholder="••••••••">
      <button class="btn btn-primary" type="submit">Sign in</button>
    </form>
    <div class="login-hint">
      
    </div>
  </div>
</div>

@endverbatim
@include('partials.footer')
@verbatim
<script src="/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
@endverbatim
