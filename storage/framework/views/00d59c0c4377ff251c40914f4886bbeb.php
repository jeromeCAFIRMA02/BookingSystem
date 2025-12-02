<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="icon" href="<?php echo e(asset('Gold Modern Law Firm Logo (1).png')); ?>" type="image/png">
     <link rel="stylesheet" href="<?php echo e(asset('css/admin.blade.css')); ?>">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <div class="left">
      <div class="logo-title">
        <img
          src="https://storage.googleapis.com/a1aa/image/d42cecab-7187-4b20-764c-6b8cbb429765.jpg"
          alt="Black circle with golden scales of justice and text Legal Connect logo"
          class="logo"
          width="80"
          height="80"
        />
        
        <div>
          <h1>Welcome to the Legal Connect</h1>
          <p class="subtitle">Offering a wide range of legal services</p>
        </div>
      </div>
      <form method="POST" action="<?php echo e(route('admin.login')); ?>">
            <?php echo csrf_field(); ?>
            <label for="username">Username</label>
            <input type="text" name="username" id="username" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password"  required>

            <div class="checkbox-container">
                <input type="checkbox" id="show-password" onchange="togglePassword()" />
                <label for="show-password">Show password</label>
            </div>

            <div class="buttons">
                <button type="button" onclick="window.location.href='<?php echo e(url('/login')); ?>'">Back</button>
                <button type="submit" class="btn btn-primary1">Log in</button>

          </div>

            </div>
        </form>

        <script>
        function togglePassword() {
            const password = document.getElementById("password");
            password.type = password.type === "password" ? "text" : "password";
        }
        </script>
      <div class="right">
        <img
        src="<?php echo e(asset('12.jpg')); ?>"
          alt="Black and white photo of Lady Justice statue holding scales and sword, with a gavel and framed photo on a table"
          width="600"
          height="900"
        />
      </div>
    </div>
  </div>
</body>
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/admin.blade.php ENDPATH**/ ?>