<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Finalize Appointment</title>
    <link rel="stylesheet" href="{{ asset('css/finalize.css') }}"> <!-- optional styling -->
</head>
<body>
    <div class="container">
       <!-- FinalizeAppointment.blade.php -->
<h1>Finalize Appointment</h1>

<p><strong>Full Name:</strong> {{ $fullname }}</p>
<p><strong>Address:</strong> {{ $address }}</p>
<p><strong>Phone:</strong> {{ $phone }}</p>
<p><strong>Consulting Type:</strong> {{ $consulting }}</p>
<p><strong>You're approval in terms:</strong> {{ $status_approval }}</p>
<p><strong>Selected Date:</strong> {{ $date }}</p>
<p><strong>Selected Time:</strong> {{ $time }}</p>

<form action="{{ route('appointment.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="fullname" value="{{ $fullname }}">
    <input type="hidden" name="address" value="{{ $address }}">
    <input type="hidden" name="phone" value="{{ $phone }}">
    <input type="hidden" name="consulting" value="{{ $consulting }}">
    <input type="hidden" name="status_approval" value="{{ $status_approval }}">
    <input type="hidden" name="schedule_date" value="{{ $date }}">
    <input type="hidden" name="schedule_time" value="{{ $time }}">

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
     <button type="button" onclick="window.location.href='{{ url('/getsched') }}'">Back</button>
</form>

    </div>




    <script>
document.querySelector('button[onclick*="getsched"]').addEventListener('click', function (e) {
    // Cancel the booked slot
    const date = "{{ $date }}";
    const time = "{{ $time }}";

    fetch('/unbook-slot', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ date, time })
    }).then(() => {
        // Redirect back to getsched
        window.location.href = '{{ url('/getsched') }}';
    }).catch(err => {
        console.error('Failed to unbook:', err);
        window.location.href = '{{ url('/getsched') }}'; // Still go back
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
