<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('KG2025 (2).png') }}" type="image/png">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/adminAccount.blade.css') }}">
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
          <a href="{{ url('/admindashboard')}}" tabindex="0">Dashboard</a>
          <a href="{{ url('/administrator') }}" >Set Appointment</a>
          <a href="{{ url('/clientstbl') }}" tabindex="0">Clients</a>
          <a href="{{ url('/adminAcceptedRequest') }}" tabindex="0">Accepted Request</a>
          <a href="{{ url('/adminDeniedRequest') }}" tabindex="0">Denied Request</a>
          <a href="{{ url('/adminAccount') }}" class="active" tabindex="0">Account</a>
        </nav>
      </div>
      
    </aside>
    <main>
      <div class="top-bar" role="banner">
        
        <div class="adminSign">Account</div>
        <div>
            <form id="logout-form" action="{{ route('custom.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <button type="button" class="btn" aria-label="Log out" onclick="document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Log out
            </button>
        </div>
      </div>
     
       <div class="account-content">
          @if (isset($user))
          <button onclick="openModal()">Edit Profile</button>

            <div id="editModal" class="modal">
                <div class="modal-content">
                    <h3>Edit Profile</h3>
                    <form method="POST" action="{{ route('adminAccount.update') }}" enctype="multipart/form-data">
                      @csrf
                      <input type="hidden" name="id" value="{{ $user->id }}">

                      <label for="image">Profile Image:</label>
                      <input type="file" name="image" accept="image/*">

                      <label for="username">Username:</label>
                      <input type="text" name="username" value="{{ $user->username }}" required>

                      <label for="email">Email:</label>
                      <input type="email" name="email" value="{{ $user->email }}" required>

                      <label for="password">Password:</label>
                      <input type="password" name="password" placeholder="Enter new password (optional)">

                      <button type="submit">Save Changes</button>
                  </form>

                </div>
            </div>

              <div class="profile-card">
                  <div class="profile-image">
                      <img src="{{ asset('storage/' . $user->image) }}" alt="Profile Picture" />
                  </div>
                  <div class="profile-info">
                      <h2>{{ $user->name }}</h2>
                      <p><strong>Username:</strong> {{ $user->username }}</p>
                      <p><strong>Email:</strong> {{ $user->email }}</p>
                      <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
                  </div>
              </div>
          @else
              <p style="color: red;">User profile could not be loaded.</p>
          @endif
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
</html>