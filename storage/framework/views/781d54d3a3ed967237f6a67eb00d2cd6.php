<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/adminAccount.blade.css')); ?>">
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
          <a href="<?php echo e(url('/admindashboard')); ?>" tabindex="0">Dashboard</a>
          <a href="<?php echo e(url('/administrator')); ?>" >Set Appointment</a>
          <a href="<?php echo e(url('/clientstbl')); ?>" tabindex="0">Clients</a>
          <a href="<?php echo e(url('/adminAcceptedRequest')); ?>" tabindex="0">Accepted Request</a>
          <a href="<?php echo e(url('/adminDeniedRequest')); ?>" tabindex="0">Denied Request</a>
          <a href="<?php echo e(url('/adminAccount')); ?>" class="active" tabindex="0">Account</a>
        </nav>
      </div>
      
    </aside>
    <main>
      <div class="top-bar" role="banner">
        
        <div class="adminSign">Account</div>
        <div>
            <form id="logout-form" action="<?php echo e(route('custom.logout')); ?>" method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
            <button type="button" class="btn" aria-label="Log out" onclick="document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Log out
            </button>
        </div>
      </div>
     
       <div class="account-content">
          <?php if(isset($user)): ?>
          <button onclick="openModal()">Edit Profile</button>

            <div id="editModal" class="modal">
                <div class="modal-content">
                    <h3>Edit Profile</h3>
                    <form method="POST" action="<?php echo e(route('adminAccount.update')); ?>" enctype="multipart/form-data">
                      <?php echo csrf_field(); ?>
                      <input type="hidden" name="id" value="<?php echo e($user->id); ?>">

                      <label for="image">Profile Image:</label>
                      <input type="file" name="image" accept="image/*">

                      <label for="username">Username:</label>
                      <input type="text" name="username" value="<?php echo e($user->username); ?>" required>

                      <label for="email">Email:</label>
                      <input type="email" name="email" value="<?php echo e($user->email); ?>" required>

                      <label for="password">Password:</label>
                      <input type="password" name="password" placeholder="Enter new password (optional)">

                      <button type="submit">Save Changes</button>
                  </form>

                </div>
            </div>

              <div class="profile-card">
                  <div class="profile-image">
                      <img src="<?php echo e(asset('storage/' . $user->image)); ?>" alt="Profile Picture" />
                  </div>
                  <div class="profile-info">
                      <h2><?php echo e($user->name); ?></h2>
                      <p><strong>Username:</strong> <?php echo e($user->username); ?></p>
                      <p><strong>Email:</strong> <?php echo e($user->email); ?></p>
                      <p><strong>Role:</strong> <?php echo e(ucfirst($user->role)); ?></p>
                  </div>
              </div>
          <?php else: ?>
              <p style="color: red;">User profile could not be loaded.</p>
          <?php endif; ?>
      </div>





      
        
    </main>
  </div>

<script>
  function openModal() {
      document.getElementById('editModal').style.display = 'block';
  }

  function closeModal() {
      document.getElementById('editModal').style.display = 'none';
  }

  // Optional: Close modal when clicking outside the content
  window.onclick = function(event) {
      let modal = document.getElementById('editModal');
      if (event.target == modal) {
          modal.style.display = "none";
      }
  }
</script>


</body>
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/adminAccount.blade.php ENDPATH**/ ?>