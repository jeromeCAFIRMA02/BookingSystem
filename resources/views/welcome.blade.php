<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('KG2025 (2).png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/welcome.blade.css') }}">
    <title>Legal Connect - Online Legal Appointments</title>
      <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <meta name="description" content="Book online legal appointments with experienced attorneys at Legal Connect">
        @endif
</head>

<body>
  
    <div class="container">
    <header>
      <a href="#" class="logo">
       <img class="logo-icon" src="{{ asset('KG2025 (2).png') }}" alt="">
        <div class="logo-text">Legal Connect</div>
      </a>
      <nav>
          <a href="{{ url('/welcome') }}" class="admin-login">Home</a>
          <a href="{{ url('/about') }}" class="admin-login">About Us</a>
          <a href="{{ url('/testemonial') }}" class="admin-login">Testimonials</a>
          <a href="{{ url('/contact') }}" class="admin-login">Contact</a>

          <!-- Profile Icon with Dropdown -->
          <div class="profile-dropdown">
            <button type="button" onclick="toggleDropdown(event)">Login/Register</button>

            <div class="dropdown-content" id="dropdownContent">
                @guest
                    <a href="{{ url('/login') }}">Login</a>
                    <a href="{{ url('/register') }}">Register</a>
                @endguest

                @auth
                    <span>Welcome, {{ Auth::user()->name }}</span>
                    <a href="{{ route('logout') }}"
                      onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @endauth
            </div>
        </div>
      </nav>


    </header>
  </div>

  <main>
    <!-- Hero Section -->
<section class="hero">
  <div class="container1">
    <div class="message">
      <span class="subtitle select-none">Legal Connect</span>
      <h1>Legal Expertise When You Need It</h1>
      <p>Schedule a consultation with our experienced attorneys to discuss your legal needs and get the expert advice you deserve.</p>
    </div>

    <div class="btn-group">
        @auth
            <a href="{{ url('/Terms') }}" class="btn btn-primary">Schedule Appointment</a>
        @endauth
        <a href="{{ url('/about') }}" class="btn btn-outline">Learn More</a>
    </div>

  </div>
</section>

    <!-- Features Section -->
    <section class="features">
      <div class="container">
        <h2>Why Choose Legal Connect</h2>
        <div class="features-grid">
          <div class="feature-card">
            <div class="feature-icon">✓</div>
            <h3>Experienced Attorneys</h3>
            <p>Our team has decades of combined experience handling complex legal matters across various practice areas.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">⚖️</div>
            <h3>Client-Centered Approach</h3>
            <p>We prioritize your needs and work diligently to achieve the best possible outcomes for your case.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">🕒</div>
            <h3>Convenient Scheduling</h3>
            <p>Easily book consultations online and connect with our attorneys at times that work for you.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">👩‍⚖️</div>
            <h3>Verified Legal Professionals</h3>
            <p>Connect only with trusted and verified lawyers, ensuring reliable legal advice every time.</p>
          </div>
        </div>
      </div>
    </section>

   
    <!-- Call to Action Section -->
    <section class="cta-section">
      <div class="container2">
        <h2>Ready to Get Started?</h2>
        <p>Our attorneys are ready to help with your legal matters. Schedule a consultation today and take the first step toward resolving your legal issues.</p>
        <a href="{{ url('/contact') }}" class="btn btn-primary1">Contact Us Now</a>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-column">
          <h3>Legal Connect</h3>
          <ul class="footer-links">
            <li><a href="{{ url('/welcome') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/testimonial') }}">Testimonials</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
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

   function closeModal() {
  document.getElementById('successModal').style.display = 'none';
}
</script>
@if(session('success'))
<div id="successModal" class="modal-overlay">
  <div class="modal-box">
    <p>{{ session('success') }}</p>
    <button onclick="closeModal()">OK</button>
  </div>
</div>
@endif


</body>
</html>