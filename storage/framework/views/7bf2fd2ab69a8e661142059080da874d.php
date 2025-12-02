<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?php echo e(asset('KG2025 (2).png')); ?>" type="image/png">
  <link rel="stylesheet" href="<?php echo e(asset('css/getsched.blade.css')); ?>">
    <title>Legal Connect</title>
</head>
<body>
     <div class="calendar-container" role="application" aria-label="Appointment calendar">
        <button type="button" onclick="window.location.href='<?php echo e(url('/appointment1')); ?>'">Back</button>
    <div class="calendar-header">
      <button id="prevMonth" aria-label="Previous month" title="Previous month">&#8249;</button>
      <div class="month-year" id="monthYear" aria-live="polite" aria-atomic="true"></div>
      <button id="nextMonth" aria-label="Next month" title="Next month">&#8250;</button>
    </div>
    <div class="weekdays" aria-hidden="true">
      <div>Sun</div>
      <div>Mon</div>
      <div>Tue</div>
      <div>Wed</div>
      <div>Thu</div>
      <div>Fri</div>
      <div>Sat</div>
    </div>
    <div class="days" id="daysGrid" role="grid" aria-label="Days of the month"></div>

    <div>
      <h2 style="text-align:center; font-weight:600; color:#374151; margin-bottom:8px;">Available Times</h2>
      <div class="time-slots" id="timeSlots" role="list" aria-label="Available time slots"></div>
    </div>
<button id="nextBtn" type="button">Next</button>
    <div class="selection-info" id="selectionInfo" aria-live="polite" aria-atomic="true"></div>

    
  </div>
  <script>
    (function() {
      const daysGrid = document.getElementById('daysGrid');
      const monthYear = document.getElementById('monthYear');
      const prevMonthBtn = document.getElementById('prevMonth');
      const nextMonthBtn = document.getElementById('nextMonth');
      const timeSlotsContainer = document.getElementById('timeSlots');
      const selectionInfo = document.getElementById('selectionInfo');

    
      // Store selected day and time
      let selectedDate = null;
      let selectedTime = null;

      // Current displayed month and year
      let currentDate = new Date();
      currentDate.setDate(1); // Set to first day of month

      function renderCalendar() {
        daysGrid.innerHTML = '';

       const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        console.log('Rendering:', { year, month, daysInMonth }); // ✅ log after it's defined

        // Display month and year text
        const monthNames = [
          "January", "February", "March", "April", "May", "June",
          "July", "August", "September", "October", "November", "December"
        ];
        monthYear.textContent = `${monthNames[month]} ${year}`;


        // Get first day of the month (0=Sun, 6=Sat)
        const firstDayIndex = new Date(year, month, 1).getDay();


        // Get number of days in previous month for leading blanks
        const prevMonthDays = new Date(year, month, 0).getDate();

        // Fill in days from previous month as disabled
        for (let i = firstDayIndex - 1; i >= 0; i--) {
          const dayDiv = document.createElement('div');
          dayDiv.className = 'day disabled';
          dayDiv.textContent = prevMonthDays - i;
          dayDiv.setAttribute('aria-disabled', 'true');
          daysGrid.appendChild(dayDiv);
        }

        // Fill in current month days
        for (let day = 1; day <= daysInMonth; day++) {
          const dayDiv = document.createElement('div');
          dayDiv.className = 'day';
          dayDiv.textContent = day;
          dayDiv.setAttribute('role', 'gridcell');
          dayDiv.setAttribute('tabindex', '0');
          dayDiv.setAttribute('aria-selected', 'false');

          // Disable past days if current month and year
          const today = new Date();
          const thisDate = new Date(year, month, day);
        

          // Highlight selected day
          if (selectedDate &&
              selectedDate.getFullYear() === year &&
              selectedDate.getMonth() === month &&
              selectedDate.getDate() === day) {
            dayDiv.classList.add('selected');
            dayDiv.setAttribute('aria-selected', 'true');
          }

          dayDiv.addEventListener('click', () => {
            if (dayDiv.classList.contains('disabled')) return;
            selectDay(year, month, day);
          });

          dayDiv.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
              e.preventDefault();
              if (!dayDiv.classList.contains('disabled')) {
                selectDay(year, month, day);
              }
            }
          });

          daysGrid.appendChild(dayDiv);
        }

        // Fill in trailing blanks for next month to complete grid (42 cells total for 6 weeks)
        const totalCells = daysGrid.children.length;
        const trailingBlanks = 42 - totalCells;
        for (let i = 1; i <= trailingBlanks; i++) {
          const dayDiv = document.createElement('div');
          dayDiv.className = 'day disabled';
          dayDiv.textContent = i;
          dayDiv.setAttribute('aria-disabled', 'true');
          daysGrid.appendChild(dayDiv);
        }
        highlightSelectedDay();
        updateSelectionInfo();


      }

      function renderTimeSlots() {
        timeSlotsContainer.innerHTML = '';

        if (!selectedDate) {
          timeSlotsContainer.innerHTML = '<p style="color:#6b7280; font-style:italic; width:100%; text-align:center;">Please select a day to see available times.</p>';
          selectionInfo.textContent = '';
          return;
        }

        const dateStr = selectedDate.getFullYear() + '-' +
                String(selectedDate.getMonth() + 1).padStart(2, '0') + '-' +
                String(selectedDate.getDate()).padStart(2, '0');

        console.log("Fetching times for:", dateStr); // debug

       fetch(`/available-times/${dateStr}`)
        .then(response => {
          if (!response.ok) throw new Error('Network response failed');
          return response.json();
        })
        .then(times => {
          if (!times.length) {
            timeSlotsContainer.innerHTML = '<p style="text-align:center; font-style:italic;">No available time slots.</p>';
            return;
          }

          times.forEach(slot => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'time-slot';
            button.textContent = `${slot.time} (${slot.available_slots} slots available)`;
            button.setAttribute('role', 'listitem');
            button.setAttribute('tabindex', '0');

            // If the slot is fully booked
            if (slot.available_slots == 0) {
              button.disabled = true;
              button.style.backgroundColor = '#f87171'; // Tailwind red-400
              button.style.cursor = 'not-allowed';
            } else {
              // Allow clicking only available ones
              button.addEventListener('click', () => {
                selectTime(slot.time, button);
              });


              if (selectedTime === slot.time) {
                button.classList.add('selected');
              }
            }

            timeSlotsContainer.appendChild(button);
          });

        })
        .catch(err => {
          console.error('Error fetching available times:', err);
          timeSlotsContainer.innerHTML = '<p style="color: red; text-align:center;">Failed to load time slots.</p>';
        });
      }


      function selectDay(year, month, day) {
        selectedDate = new Date(year, month, day);
        selectedTime = null;
        renderTimeSlots(); // ✅ only re-render time slots
        updateSelectionInfo(); // optional: reflect selected date in text
        highlightSelectedDay(); // ⬅️ (see below)
      }
           function highlightSelectedDay() {
            if (!selectedDate) return; // ✅ Avoid null error

            const allDays = document.querySelectorAll('.day');
            allDays.forEach(day => {
              day.classList.remove('selected');
              day.setAttribute('aria-selected', 'false');
            });

            const year = selectedDate.getFullYear();
            const month = selectedDate.getMonth();
            const date = selectedDate.getDate();

            allDays.forEach(day => {
              if (
                parseInt(day.textContent) === date &&
                !day.classList.contains('disabled')
              ) {
                day.classList.add('selected');
                day.setAttribute('aria-selected', 'true');
              }
            });
          }



      function selectTime(time, button) {
        // If the time is already selected, unselect it
        if (selectedTime === time) {
          selectedTime = null;
          button.classList.remove('selected');
        } else {
          // Deselect any previously selected slot
          document.querySelectorAll('.time-slot').forEach(btn => {
            btn.classList.remove('selected');
          });

          // Select the new one
          selectedTime = time;
          button.classList.add('selected');
        }

        updateSelectionInfo();
      }



      function updateSelectionInfo() {
        if (selectedDate && selectedTime) {
          const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
          const dateStr = selectedDate.toLocaleDateString(undefined, options);
          selectionInfo.textContent = `Selected appointment: ${dateStr} at ${selectedTime}`;
        } else if (selectedDate) {
          const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
          const dateStr = selectedDate.toLocaleDateString(undefined, options);
          selectionInfo.textContent = `Selected day: ${dateStr}. Please select a time.`;
        } else {
          selectionInfo.textContent = '';
        }
      }

      prevMonthBtn.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        selectedDate = null;
        selectedTime = null;
        renderCalendar();
      });

      nextMonthBtn.addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        selectedDate = null;
        selectedTime = null;
        renderCalendar();
      });

      nextBtn.addEventListener('click', () => {
        if (!selectedDate || !selectedTime) {
          alert('Please select a date and time before proceeding.');
          return;
        }

        const dateStr = selectedDate.getFullYear() + '-' +
                  String(selectedDate.getMonth() + 1).padStart(2, '0') + '-' +
                  String(selectedDate.getDate()).padStart(2, '0');

        sessionStorage.setItem('selectedDate', dateStr);
        sessionStorage.setItem('selectedTime', selectedTime);

        fetch('/book-slot', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({ date: dateStr, time: selectedTime })
          })
          .then(res => res.json())
          .then(data => {
            if (data.status !== 'success') {
              alert(data.message || 'Slot could not be booked.');
            } else {
              window.location.href = `<?php echo e(url('/FinalizeAppointment')); ?>?date=${dateStr}&time=${encodeURIComponent(selectedTime)}`;
            }
          })
          .catch(err => {
            console.error('Booking failed:', err);
            alert('Something went wrong while booking.');
          });

      });

      // Initialize calendar on load
      renderCalendar();

    })(); // ✅ this ends the IIFE

  </script>
</body>
</html><?php /**PATH D:\xampp\htdocs\new_app\resources\views/getsched.blade.php ENDPATH**/ ?>