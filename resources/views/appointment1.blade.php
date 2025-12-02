<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="{{ asset('KG2025 (2).png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('css/appointment1.blade.css') }}">
  <title>Appointment Form</title>
  <style>
   
  </style>
</head>
<body>
  <div class="container" role="main">
    <div class="left">
      <img
        src="KG2025 (2).png"
        alt="Legal Council logo with golden scales of justice on black circular background"
        class="logo"
        width="50"
        height="50"
      />
      <h1>Get your Appointment</h1>
      <form method="POST" action="{{ url('/appointment/step1') }}"
>
          @csrf
          <label for="fullname">Full name</label>
          <input type="text" id="fullname" name="fullname" value="{{ session('fullname') }}" required />

          <label for="address">Address</label>
          <input type="text" id="address" name="address" value="{{ session('address') }}" required />

          <label for="phone">Phone Number</label>
          <input type="tel" id="phone" name="phone" value="{{ session('phone') }}" required />

          <input type="hidden" name="schedule_date" value="{{ \Carbon\Carbon::now()->toDateString() }}">

          <label for="consulting">Consulting</label>
          <select id="consulting" name="consulting" value="{{ session('consulting') }}" required>
              <option value="" >Select</option>
              <option value="legal">Legal Consultation</option>
              <option value="tax">Tax Advisory</option>
              <option value="business">Business Formation</option>
          </select>
           <input type="hidden" name="status_approval" value="{{ session('status_approval') }}">
          <div class="buttons">
              <button type="button" onclick="window.location.href='{{ url('/welcome') }}'">Back</button>
              <button type="submit" class="btn btn-primary1">Next</button>
          </div>
      </form>

    </div>
  </div>

</body>
</html>