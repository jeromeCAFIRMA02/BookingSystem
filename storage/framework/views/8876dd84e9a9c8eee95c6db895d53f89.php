<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
   <link rel="stylesheet" href="<?php echo e(asset('css/clientstbl.blade.css')); ?>">
   <link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
    <title>Document</title>
    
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
          <a href="<?php echo e(url('/administrator')); ?>" tabindex="0">Set Appointment</a>
          <a href="<?php echo e(url('/clientstbl')); ?>" class="active"  tabindex="0">Clients</a>
          <a href="<?php echo e(url('/adminAcceptedRequest')); ?>" tabindex="0">Accepted Request</a>
          <a href="<?php echo e(url('/adminDeniedRequest')); ?>" tabindex="0">Denied Request</a>
          <a href="<?php echo e(url('/adminAccount')); ?>"  tabindex="0">Account</a>
        </nav>
      </div>
      
    </aside>
    <main>
      <?php if(session('success')): ?>
        <div id="flashModal" class="flash-modal">
          <div class="flash-modal-content">
            <span class="flash-close" onclick="document.getElementById('flashModal').style.display='none'">&times;</span>
            <p><?php echo e(session('success')); ?></p>
          </div>
        </div>
      <?php endif; ?>
      <!-- Add Client Modal -->
       <div id="addClientModal" class="modal" style="display: none;">
          <div class="modal-content">
            <span class="close" onclick="document.getElementById('addClientModal').style.display='none'">&times;</span>

            <div class="modal-left">
               <form id="addClientForm" method="POST" action="<?php echo e(route('appointments.newStore')); ?>" enctype="multipart/form-data">
                  <?php echo csrf_field(); ?>

                  <label for="new_fullname">Fullname:</label>
                  <input type="text" name="fullname" id="new_fullname" required>

                  <label for="new_address">Address:</label>
                  <input type="text" name="address" id="new_address" required>

                  <label for="new_phone">Phone:</label>
                  <input type="text" name="phone" id="new_phone" required>

                  <label for="new_consulting">Consulting:</label>
                  <input type="text" name="consulting" id="new_consulting" required>

                  <label for="new_selected_date">Date:</label>
                  <input type="date" name="selected_date" id="new_selected_date" required>

                  <label for="new_selected_time">Time:</label>
                  <input type="time" name="selected_time" id="new_selected_time" required>

                  <label for="new_term_status">Term Status:</label>
                  <input type="text" name="term_status" id="new_term_status" required>


                 

                  <button type="submit">Add Client</button>
              
              </div>

              <div class="modal-right">
                <img id="preview_id_front" src="#" alt="Front ID Preview">
                  <label for="id_front">Upload Front ID:</label>
                  <input type="file" name="id_front" id="id_front" accept="image/*" required>
                <img id="preview_id_back" src="#" alt="Back ID Preview">
                  <label for="id_back">Upload Back ID:</label>
                  <input type="file" name="id_back" id="id_back" accept="image/*" required>
              </div>
           </form>
          </div>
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
            <input type="text" name="selected_date" id="selected_date" required>

            <label for="selected_time">Time:</label>
            <input type="text" name="selected_time" id="selected_time" required>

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





      <div class="top-bar" role="banner">
       <button type="button" class="top-btn" onclick="document.getElementById('addClientModal').style.display='flex'">Add Clients</button>


        <div>
            <form id="logout-form" action="<?php echo e(route('custom.logout')); ?>" method="POST" style="display: none;">
                <?php echo csrf_field(); ?>
            </form>
            <button type="button" class="btn" aria-label="Log out" onclick="document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Log out
            </button>
        </div>
      </div>
     <section class="table-wrapper">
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
              <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <tr>
                <td><?php echo e($appointment->id); ?></td>
                <td><?php echo e($appointment->fullname); ?></td>
                <td><?php echo e($appointment->address); ?></td>
                <td><?php echo e($appointment->phone); ?></td>
                <td><?php echo e($appointment->consulting); ?></td>
                <td><?php echo e($appointment->appointment_approval); ?></td>
                <td>
                  <form action="<?php echo e(route('appointments.approve', $appointment->id)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    <button class="info-btn" type="submit" title="Approve">
                      <i class="fas fa-check-circle"></i> APPROVE
                    </button>
                  </form>

                 <button class="info-btn view-btn" title="See Info" data-id="<?php echo e($appointment->id); ?>">
                  <i class="fas fa-eye"></i> VIEW INFORMATION
                </button>


                </td>

              </tr>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
          </table>
        </div>
      </section>
 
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
  document.querySelectorAll('.view-btn').forEach(button => {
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
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/clientstbl.blade.php ENDPATH**/ ?>