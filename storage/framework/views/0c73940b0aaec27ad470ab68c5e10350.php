<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
<link rel="stylesheet" href="<?php echo e(asset('css/testimonial.blade.css')); ?>">
<title>Legal Connect</title>
<style>
 
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
</head>
<body>
  <div class="container">
    <header>
      <a href="#" class="logo">
         <img class="logo-icon" src="<?php echo e(asset('KG2025 (2).png')); ?>" alt="">
        <div class="logo-text">Legal Connect</div>
      </a>
      <nav>
            <a href="<?php echo e(url('/welcome')); ?>" class="admin-login">Home</a>
            <a href="<?php echo e(url('/about')); ?>" class="admin-login">About Us</a>
            <a href="<?php echo e(url('/testemonial')); ?>" class="admin-login">Testemonials</a>
            <a href="<?php echo e(url('/contact')); ?>" class="admin-login">Contact</a>
            <!-- Profile Icon with Dropdown -->
          <div class="profile-dropdown">
            <button type="button" onclick="toggleDropdown(event)">Login/Register</button>

            <div class="dropdown-content" id="dropdownContent">
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(url('/login')); ?>">Login</a>
                    <a href="<?php echo e(url('/register')); ?>">Register</a>
                <?php endif; ?>

                <?php if(auth()->guard()->check()): ?>
                    <span>Welcome, <?php echo e(Auth::user()->name); ?></span>
                    <a href="<?php echo e(route('logout')); ?>"
                      onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                        <?php echo csrf_field(); ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        </nav>

    </header>
 <section class="hero">
     <img class="bg-img" src="<?php echo e(asset('a.jpg')); ?>" alt="Hero background image" />
    <div class="container1">
      
      <div class="message">
        <span class="subtitle select-none">Legal Connect</span>
        <h1>Book Appointments Easily and Securely</h1>
        <p>Seamless scheduling for legal consultations. Reliable, private, and always accessible.</p>
      </div>
    </div>
  </section>
  
   
    <div class="flex md-flex-row flex-column space-x-3" style="gap: 48px;">
      <!-- Recent Feedbacks -->
      <div class="md-w-1-2" style="flex:1;">
        <h2 class="font-semibold text-base" style="font-weight:600; font-size:16px; margin-bottom:16px;">Recent Feedbacks</h2>
        <div class="review-card" style="margin-bottom:16px;">
          <img src="<?php echo e(asset('JENICO_BALDONADO.jpg')); ?>" alt="Portrait of a man with beard wearing a red plaid shirt" class="w-16 h-16 rounded-full" />
          <div class="review-content">
            <div class="flex justify-between items-center mb-1" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
              <span class="review-name">Jenico Aligam Baldonado</span>
              
            </div>
            <p class="review-text">Tagaluto ng pancit canton/ front end developer</p>
          </div>
        </div>
        <div class="review-card" style="margin-bottom:16px;">
          <img src="<?php echo e(asset('Jerome_cafirma.jpg')); ?>" alt="Portrait of a blonde woman smiling wearing a white top" class="w-16 h-16 rounded-full" />
          <div class="review-content">
            <div class="flex justify-between items-center mb-1" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
              <span class="review-name">Jerome Abalos Cafirma</span>
             
            </div>
            <p class="review-text">Front end/Backend programmer</p>
          </div>
        </div>
        <div class="review-card">
          <img src="<?php echo e(asset('Jessica_Taberna.jpg')); ?>" alt="Portrait of a man with beard wearing a green shirt" class="w-16 h-16 rounded-full" />
          <div class="review-content">
            <div class="flex justify-between items-center mb-1" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
              <span class="review-name">Jessica Taberna</span>
              
            </div>
            <p class="review-text">Financer</p>
          </div>
        </div>
      </div>
      <!-- Add a Review -->
      <div class="md-w-1-2" style="flex:1; margin-top: 32px;">
        <h2 class="font-semibold text-base" style="font-weight:600; font-size:16px; margin-bottom:16px;">Send your Feedback</h2>
        <form action="<?php echo e(route('review.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
          <div style="margin-bottom:16px;">
            <label for="name" style="font-weight:600; font-size:12px; color:#4b5563;">Name <span style="color:#f6c23e;">*</span></label>
            <input type="text" id="name" name="name" placeholder="John Doe" />
          </div>
          <div style="margin-bottom:16px;">
            <label for="email" style="font-weight:600; font-size:12px; color:#4b5563;">Email <span style="color:#f6c23e;">*</span></label>
            <input type="email" id="email" name="email" placeholder="John Doe@gmail.com" />
          </div>
          <div style="margin-bottom:16px;">
            <label for="review" style="font-weight:600; font-size:12px; color:#4b5563;">Write Your Review <span style="color:#f6c23e;">*</span></label>
            <textarea id="review" name="review" rows="3" placeholder="Write here"></textarea>
          </div>
          <div style="margin-bottom:16px;">
            <label for="image" style="font-weight:600; font-size:12px; color:#4b5563;">Upload Image (optional)</label>
            <input type="file" id="image" name="image" accept="image/*" />
          </div>
          <button type="submit">Submit</button>
        </form>
      </div>
    </div>
  </div>

 <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-column">
          <h3>Legal Connect</h3>
          <ul class="footer-links">
            <li><a href="<?php echo e(url('/welcome')); ?>">Home</a></li>
            <li><a href="<?php echo e(url('/about')); ?>">About</a></li>
            <li><a href="<?php echo e(url('/testemonial')); ?>">Testimonials</a></li>
            <li><a href="<?php echo e(url('/contact')); ?>">Contact</a></li>
          </ul>
        </div>
        <div class="footer-column">
          <h3>Services</h3>
          <ul class="footer-links">
            <li><a href="#">Family Law</a></li>
            <li><a href="#">Personal Injury</a></li>
            <li><a href="#">Real Estate</a></li>
            <li><a href="#">Business Law</a></li>
          </ul>
        </div>
     </div>
     <div class="footer-bottom">
        <p>&copy; 2025 Legal Connect All rights reserved.</p>
      </div>
  </footer>
   <script>
    function toggleDropdown(event) {
        event.stopPropagation(); // Prevent window click from closing immediately
        var dropdown = document.getElementById("dropdownContent");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    // Close dropdown when clicking outside
    window.onclick = function(event) {
        var dropdown = document.getElementById("dropdownContent");
        if (!event.target.closest('.profile-dropdown')) {
            dropdown.style.display = "none";
        }
    };
  </script>
</body>
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/testimonial.blade.php ENDPATH**/ ?>