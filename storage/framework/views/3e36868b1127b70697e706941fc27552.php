<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/admindashboard.blade.css')); ?>">
</head>
<body>
     <div class="container">
    <aside class="sidebar" role="complementary" aria-label="Sidebar navigation">
      <div>
        <div class="logo-container">
          <img
            src="KG2025 (2).png"
            alt="LegalConnect logo with black background and golden scales of justice icon"
            width="80"
            height="80"
          />
          <p>LegalConnect</p>
        </div>
        <nav>
          <a href="<?php echo e(url('/admindashboard')); ?>"class="active" tabindex="0">Dashboard</a>
          <a href="<?php echo e(url('/administrator')); ?>" >Set Appointment</a>
          <a href="<?php echo e(url('/clientstbl')); ?>" tabindex="0">Clients</a>
          <a href="<?php echo e(url('/adminAcceptedRequest')); ?>" tabindex="0">Accepted Request</a>
          <a href="<?php echo e(url('/adminDeniedRequest')); ?>" tabindex="0">Denied Request</a>
          <a href="<?php echo e(url('/adminAccount')); ?>" tabindex="0">Account</a>
        </nav>
      </div>
      
    </aside>
    <main>
      <div class="top-bar" role="banner">
        
        <div class="adminSign">Administrator Dashboard</div>
      <div>
          <form id="logout-form" action="<?php echo e(route('custom.logout')); ?>" method="POST" style="display: none;">
              <?php echo csrf_field(); ?>
          </form>
          <button type="button" class="btn" aria-label="Log out" onclick="document.getElementById('logout-form').submit();">
              <i class="fas fa-sign-out-alt"></i> Log out
          </button>
      </div>
        
    </main>
  </div>



</body>
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/admindashboard.blade.php ENDPATH**/ ?>