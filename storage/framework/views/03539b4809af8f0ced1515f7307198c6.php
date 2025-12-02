<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
<title>Legal Connect</title>
<link rel="stylesheet" href="<?php echo e(asset('css/about.blade.css')); ?>">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Roboto+Condensed&display=swap" rel="stylesheet" />
</head>
<body>
  <!-- Section 1: Hero -->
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
    
   
      <div class="message">
        <span class="subtitle select-none">Legal Connect</span>
        <h1>About Us.</h1>
        <p>Legal Connect genuinely cares, guiding clients with trust and personalized support.</p>
      </div>
      
  </section>
  <!-- Section 2: We take care of our clients -->
  <section class="section-message">
    <div class="text-content">
      <span class="pretitle select-none">THE MESSAGE</span>
      <h2>We take care of<br />our clients</h2>
      <p>
       At Legal Connect, we believe that every client deserves not only expert legal advice but also genuine care and respect throughout their journey. We understand that legal matters often come with stress, uncertainty, and high stakes. That’s why we prioritize attentive communication, transparency, and personalized support. Our team is committed to listening closely, understanding each client's unique needs, and ensuring they feel informed and empowered at every step..<br /><br />
        What sets Legal Connect apart is our client-first philosophy. We don’t just handle cases — we build trust. Whether it’s providing timely updates, explaining legal jargon in plain language, or being available when you need us most, we go beyond expectations to make our clients feel valued and protected. Your peace of mind is our priority, and we work tirelessly to earn and keep your confidence.
      </p>
    </div>
    <div class="image-content">
      <img src="https://storage.googleapis.com/a1aa/image/97e8cb04-ebfa-4c2f-5485-f4207a2e3658.jpg" alt="Black and white statue of Lady Justice holding scales in left hand and sword in right hand on gold background" />
    </div>
  </section>
  <!-- Section 3: Atty Karen Guillermo 
 -->
  <section class="section-james">
    <div class="image-wrapper">
      <img src="<?php echo e(asset('clients image.jpg')); ?>" alt="Portrait of James Lawson, senior partner and CEO, wearing a black suit, white shirt, gold tie, and glasses, smiling on black background" />
    </div>
    <div class="content-wrapper">
      <div class="full-span">
        <span class="pretitle select-none"></span>
        <h3>Atty Karen Guillermo 
</h3>
        <div class="underline"></div>
      </div>
      <p><span class="dropcap">L</span>orem ipsum dolor sit amet, congue posuere ultricies ligula, sed diam con vall enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut cusmco tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat.</p>
      <div class="highlight">
        At Lawson Group our<br />
        main goal is benefit and<br />
        happiness of<br />
        our clients.
      </div>
      <p>Ut wisi enim ad minim veniam, quis nostrud exerci tation ullamcorper suscipit lobortis nisl ut aliquip ex ea commodo consequat. Duis autem vel eum iriure dolor in hendrerit. Duis autem vel eum iriure dolor in hendrerit. Duis autem vel eum iriure dolor in hendrerit. Duis autem vel eum iriure dolor in hendrerit.</p>
      <div class="page-indicator">01 / <strong>05</strong></div>
    </div>
  </section>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js"></script>

   <!-- Practice Areas -->
    <section class="practice-areas">
      <div class="container">
        <h2>Our Practice Areas</h2>
        <div class="areas-grid">
          <div class="area-card">
            <h3>Family Law</h3>
            <p>Divorce, child custody, adoption, and other family-related legal matters.</p>
          </div>
          <div class="area-card">
            <h3>Personal Injury</h3>
            <p>Accidents, medical malpractice, and seeking compensation for injuries.</p>
          </div>
          <div class="area-card">
            <h3>Real Estate</h3>
            <p>Property transactions, landlord-tenant disputes, and title issues.</p>
          </div>
          <div class="area-card">
            <h3>Business Law</h3>
            <p>Entity formation, contracts, compliance, and business litigation.</p>
          </div>
          <div class="area-card">
            <h3>Criminal Law</h3>
            <p>Entity formation, defends individuals or entities charged with crimes.</p>
            </div>
          <div class="area-card">
            <h3>Human Rights Law</h3>
            <p>Entity formation, advocates for the protection of fundamental human rights.</p>
          </div>
        </div>
      </div>
    </section>

<footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-column">
          <h3>Legal Connect</h3>
          <ul class="footer-links">
            <li><a href="<?php echo e(url('/welcome')); ?>">Home</a></li>
            <li><a href="<?php echo e(url('/about')); ?>">About</a></li>
            <li><a href="<?php echo e(url('/testimonial')); ?>">Testimonials</a></li>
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
            <li><a href="#">Criminal Law</a></li>
            <li><a href="#">Human Rights Law</a></li>
            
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
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/about.blade.php ENDPATH**/ ?>