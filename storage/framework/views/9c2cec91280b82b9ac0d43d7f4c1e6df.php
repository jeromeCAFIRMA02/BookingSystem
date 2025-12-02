<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Finalize Appointment</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/finalize.css')); ?>"> <!-- optional styling -->
</head>
<body>
    <div class="container">
       <!-- FinalizeAppointment.blade.php -->
<h1>Finalize Appointment</h1>

<p><strong>Full Name:</strong> <?php echo e($fullname); ?></p>
<p><strong>Address:</strong> <?php echo e($address); ?></p>
<p><strong>Phone:</strong> <?php echo e($phone); ?></p>
<p><strong>Consulting Type:</strong> <?php echo e($consulting); ?></p>
<p><strong>You're approval in terms:</strong> <?php echo e($status_approval); ?></p>
<p><strong>Selected Date:</strong> <?php echo e($date); ?></p>
<p><strong>Selected Time:</strong> <?php echo e($time); ?></p>

<form action="<?php echo e(route('appointment.submit')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="fullname" value="<?php echo e($fullname); ?>">
    <input type="hidden" name="address" value="<?php echo e($address); ?>">
    <input type="hidden" name="phone" value="<?php echo e($phone); ?>">
    <input type="hidden" name="consulting" value="<?php echo e($consulting); ?>">
    <input type="hidden" name="status_approval" value="<?php echo e($status_approval); ?>">
    <input type="hidden" name="schedule_date" value="<?php echo e($date); ?>">
    <input type="hidden" name="schedule_time" value="<?php echo e($time); ?>">

    <!-- Upload ID Front -->
<label for="id_front">Upload ID Front:</label>
<input type="file" id="id_front" name="id_front" accept="image/*" required>
<br>
<img id="preview_front" src="" alt="Front ID Preview" style="max-width: 200px; display: none; margin-top: 8px;">
<br>
<button type="button" onclick="resetImage('id_front', 'preview_front')">Remove Front Image</button>

<br><br>

<!-- Upload ID Back -->
<label for="id_back">Upload ID Back:</label>
<input type="file" id="id_back" name="id_back" accept="image/*" required>
<br>
<img id="preview_back" src="" alt="Back ID Preview" style="max-width: 200px; display: none; margin-top: 8px;">
<br>
<button type="button" onclick="resetImage('id_back', 'preview_back')">Remove Back Image</button>

   
    <button type="submit">Submit Appointment</button>
     <button type="button" onclick="window.location.href='<?php echo e(url('/getsched')); ?>'">Back</button>
</form>

    </div>




    <script>
document.querySelector('button[onclick*="getsched"]').addEventListener('click', function (e) {
    // Cancel the booked slot
    const date = "<?php echo e($date); ?>";
    const time = "<?php echo e($time); ?>";

    fetch('/unbook-slot', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify({ date, time })
    }).then(() => {
        // Redirect back to getsched
        window.location.href = '<?php echo e(url('/getsched')); ?>';
    }).catch(err => {
        console.error('Failed to unbook:', err);
        window.location.href = '<?php echo e(url('/getsched')); ?>'; // Still go back
    });
});

// Preview images
document.getElementById('id_front').addEventListener('change', function (event) {
    previewImage(event.target, 'preview_front');
});
document.getElementById('id_back').addEventListener('change', function (event) {
    previewImage(event.target, 'preview_back');
});

function previewImage(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);

    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}

// Reset image selection and preview
function resetImage(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    input.value = ''; // Clear file input
    preview.src = '';
    preview.style.display = 'none';
}
</script>

</body>
</html>
<?php /**PATH D:\xampp\htdocs\new_app\resources\views/FinalizeAppointment.blade.php ENDPATH**/ ?>