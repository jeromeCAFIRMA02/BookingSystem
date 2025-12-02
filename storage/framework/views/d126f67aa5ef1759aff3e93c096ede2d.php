<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
    <title>Document</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/adminDeniedRequest.blade.css')); ?>">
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
          <a href="<?php echo e(url('/adminDeniedRequest')); ?>" class="active" tabindex="0">Denied Request</a>
          <a href="<?php echo e(url('/adminAccount')); ?>" tabindex="0">Account</a>
        </nav>
      </div>
      
    </aside>
    <main>
      <div class="top-bar" role="banner">
        
          <div class="adminSign">Denied Request</div>
        <div>
            <form id="logout-form" action="<?php echo e(route('custom.logout')); ?>" method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
            <button type="button" class="btn" aria-label="Log out" onclick="document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Log out
            </button>
        </div>
      <div id="infoModal" class="modal" style="display: none;">
            <div class="modal-content">
              <span class="close" onclick="document.getElementById('infoModal').style.display='none'">&times;</span>

              <div class="modal-left">
                <form id="updateForm" method="POST" action="/appointments/update/ID">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('PATCH'); ?>
                  <input type="hidden" id="appointment_id" name="id">

                  <label for="fullname">Fullname:</label>
                  <input type="text" name="fullname" id="fullname" required>

                  <label for="address">Address:</label>
                  <input type="text" name="address" id="address" required>

                  <label for="phone">Phone:</label>
                  <input type="text" name="phone" id="phone" required>

                  <label for="consulting">Consulting:</label>
                  <input type="text" name="consulting" id="consulting" required>

                  <label for="selected_date">Date:</label>
                  <input type="date" name="selected_date" id="selected_date" required>

                  <label for="selected_time">Time:</label>
                  <input type="time" name="selected_time" id="selected_time" required>

                  <label for="term_status">Term Status:</label>
                  <input type="text" name="term_status" id="term_status" required>

                  <button type="submit">Update Info</button>
                </form>
              </div>

              <div class="modal-right">
                <img id="id_front_preview" src="#" alt="Front ID">
                <img id="id_back_preview" src="#" alt="Back ID">
              </div>
            </div>
        </div>
      </div>
        <div>
          <div class="table-container">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Fullname</th>
                  <th>Address</th>
                  <th>Phone</th>
                  <th>Consulting</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                  <?php if($appointment->appointment_approval === 'denied'): ?>
                    <tr>
                      <td><?php echo e($appointment->id); ?></td>
                      <td><?php echo e($appointment->fullname); ?></td>
                      <td><?php echo e($appointment->address); ?></td>
                      <td><?php echo e($appointment->phone); ?></td>
                      <td><?php echo e($appointment->consulting); ?></td>
                      <td><?php echo e(ucfirst($appointment->appointment_approval)); ?></td>
                      <td>
                        <button title="See Info" data-id="<?php echo e($appointment->id); ?>" class="btn-view">
                            <i class="fas fa-eye"></i> VIEW INFORMATION
                        </button>
                        <form method="POST" action="<?php echo e(url('/appointments/delete/' . $appointment->id)); ?>" style="display:inline;">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('DELETE'); ?>

                          <button type="submit" class="btn-remove" onclick="return confirm('Are you sure you want to delete this appointment?')">
                            REMOVE
                          </button>
                        </form>

                        <form method="POST" action="<?php echo e(url('/appointments/reaccept/' . $appointment->id)); ?>" style="display:inline;">
                          <?php echo csrf_field(); ?>
                          <?php echo method_field('PUT'); ?>

                          <button type="submit" class="btn-reaccept" onclick="return confirm('Mark this appointment as approved?')">
                            RE-ACCEPT
                          </button>
                        </form>
                      </td>
                    </tr>
                  <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                  <tr>
                    <td colspan="7" style="text-align: center;">No denied appointments found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

        </div>
    </main>
  </div>

<script>
  // Auto-close after 4 seconds
  window.onload = function() {
    const modal = document.getElementById('flashModal');
    if(modal){
      setTimeout(() => {
        modal.style.display = 'none';
      }, 4000);
    }
  };
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  // Ensure modal only opens on button click
  document.querySelectorAll('.btn-view').forEach(button => {
    button.addEventListener('click', function () {
      const id = this.getAttribute('data-id');
      fetch(`/appointments/${id}`)
        .then(res => res.json())
        .then(data => {
          // Populate modal fields
          document.getElementById('appointment_id').value = data.id;
          document.getElementById('fullname').value = data.fullname;
          document.getElementById('address').value = data.address;
          document.getElementById('phone').value = data.phone;
          document.getElementById('consulting').value = data.consulting;
          document.getElementById('selected_date').value = data.selected_date;
          document.getElementById('selected_time').value = data.selected_time;
          document.getElementById('term_status').value = data.term_status;
          document.getElementById('id_front_preview').src = `/storage/${data.id_front}`;
          document.getElementById('id_back_preview').src = `/storage/${data.id_back}`;
          
          // Only show modal after data loaded
          document.getElementById('infoModal').style.display = 'flex';
        });
    });
  });

  // Modal close on outside click
  window.onclick = function(event) {
    const modal = document.getElementById('infoModal');
    if (event.target === modal) {
      modal.style.display = "none";
    }
  }

  // Flash message auto-close
  const flash = document.getElementById('flashModal');
  if (flash) {
    setTimeout(() => {
      flash.style.display = 'none';
    }, 4000);
  }

});
</script>

<script>
  window.onclick = function(event) {
    const modal = document.getElementById('infoModal');
    if (event.target === modal) {
      modal.style.display = "none";
    }
  }
</script>
<script>
  window.addEventListener('click', function (event) {
    const modal = document.getElementById('addClientModal');
    if (event.target === modal) {
      modal.style.display = 'none';
    }
  });
</script>


</body>
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/adminDeniedRequest.blade.php ENDPATH**/ ?>