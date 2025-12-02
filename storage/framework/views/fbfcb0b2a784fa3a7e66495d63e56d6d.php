<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legal Connect</title>
    <link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link rel="stylesheet" href="<?php echo e(asset('css/contact.blade.css')); ?>">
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
  </div>
    <div class="hero">
     <img class="bg-img" src="<?php echo e(asset('d2.jpg')); ?>" alt="Hero background image" />
    <div class="container1">
      
      <div class="message">
        <span class="subtitle select-none">Legal Connect</span>
        <h1>Contact Information.</h1>
        <p>Get in touch with us for reliable legal assistance.</p>
      </div>
    </div>
  </div>
  <!-- Contact Info and Map Section -->
<section class="container contact-section" aria-label="Contact information and location map">
  <div class="contact-left">
    <h2>Get in touch</h2>
    <p class="description">Get in touch with us today for expert legal advice, consultation, and trusted notarial services near you.</p>

    <div class="contact-item">
      <div class="icon-box" aria-hidden="true">
        <i class="fas fa-map-marker-alt"></i>
      </div>
      <div class="contact-text">
        <h3>Head Office</h3>
        <p>Diffun, Quirino, Philippines</p>
      </div>
    </div>

    <div class="contact-item">
      <div class="icon-box" aria-hidden="true">
        <i class="fas fa-envelope"></i>
      </div>
      <div class="contact-text">
        <h3>Email us</h3>
        <p>LegalConnect@gmail.com</p>
      </div>
    </div>

    <div class="contact-item">
      <div class="icon-box" aria-hidden="true">
        <i class="fas fa-phone-alt"></i>
      </div>
      <div class="contact-text">
        <h3>Call us</h3>
        <p>Phone : +6221.2002.2012,<br />Fax : +6221.2002.2913</p>
      </div>
    </div>
  </div>

  <div class= "maps">
    <div class="contact-right" aria-label="Office building photo and location map">
    <img src="<?php echo e(asset('maps.png')); ?>" alt="Hero backgroung image"/>
  </div>
  <div class="contact-right1" aria-label="Office building photo and location map">
     <img src="<?php echo e(asset('Ss1.png')); ?>" alt="Hero backgroung image"/>
  </div>
  </div>
</section>

<!-- Send us a message Section -->
<section class="message-section" aria-label="Send us a message form">
  <h2>Send us a message</h2>
  <p>Have questions or concerns? Send us a message anytime below.</p>

  <form class="message-form" action="<?php echo e(route('message.store')); ?>" method="POST" novalidate>
    <?php echo csrf_field(); ?>

    <div class="form-row">
      <div class="form-group">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" placeholder="Name" />
      </div>
      
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" placeholder="Phone" />
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="Email" />
      </div>
    </div>

    <div class="form-row">
      <div class="form-group full-width">
        <label for="subject">Subject</label>
        <input id="subject" name="subject" type="text" placeholder="Subject" />
      </div>
    </div>

    <div class="form-row">
      <div class="form-group full-width">
        <label for="message">Message</label>
        <textarea id="message" name="message" placeholder="Message" rows="4"></textarea>
      </div>
    </div>

    <button type="submit" class="send-button" aria-label="Send message">
      <i class="fas fa-paper-plane" aria-hidden="true"></i> SEND MESSAGE
    </button>
  </form>
</section>

<!-- Social Media Section -->
<section class="social-section" aria-label="Follow our social media">
  <p>Follow our social media</p>
  <div class="social-icons">
    <a href="#" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
    <a href="#" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
    <a href="#" aria-label="Twitter" title="Twitter"><i class="fab fa-twitter"></i></a>
    <a href="#" aria-label="YouTube" title="YouTube"><i class="fab fa-youtube"></i></a>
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
          </ul>
        </div>
     </div>
     <div class="footer-bottom">
        <p>&copy; 2025 Legal Connect All rights reserved.</p>
      </div>
  </footer>
<!-- Font Awesome -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/js/all.min.js" crossorigin="anonymous"></script>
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
</html>
<?php /**PATH D:\xampp\htdocs\new_app\resources\views/contact.blade.php ENDPATH**/ ?>