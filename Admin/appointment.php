<?php include('navbar.php');
      include('light.php');
;?>
<style>
  .day {
    min-height: 90px;
    border: 1px solid #dee2e6;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    margin: 2px 0;
    border-radius: 8px;
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
    padding: 6px 2px;
    position: relative;
  }
  .day-number {
    font-size: 1.7em;
    font-weight: bold;
    color: primary;
    margin-bottom: 8px;
    border-radius: 50%;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 4px rgba(0,0,0,0.07);
  }
  .appointment-box {
    font-size: 1.2em;
    font-weight: 600;
    color: #fff !important; /* Ensure appointment text is always visible */
    border-radius: 6px;
    padding: 4px 10px;
    margin-top: 6px;
    box-shadow: 0 1px 4px rgba(0,123,255,0.12);
    min-width: 80px;
    text-align: center;
    border: 2px solid #004080;
    z-index: 2;
    position: relative;
  }
  /* Highlight today's date */
  .today {
    background: #007bff !important;
    color: #fff !important;
    box-shadow: 0 2px 8px rgba(0,123,255,0.18);
  }
</style>
  

    <!-- Main Content -->
      <div class="main-content">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Appointments</h3>
    </div>

    <!-- Controls -->
    <div class="d-flex justify-content-between align-items-center mb-3 calendar-header">
      <div>
        <button class="btn btn-outline-secondary" id="prevYearBtn">&laquo;&laquo;</button>
        <button class="btn btn-outline-secondary" id="prevMonthBtn">&laquo;</button>
        <button class="btn btn-outline-secondary" id="nextMonthBtn">&raquo;</button>
        <button class="btn btn-outline-secondary" id="nextYearBtn">&raquo;&raquo;</button>
        <button class="btn btn-outline-secondary" id="todayBtn">Today</button>
      </div>
      <h5 id="monthLabel"></h5>
      <div>
        <button class="btn btn-sm btn-primary" id="monthViewBtn">Month</button>
        <button class="btn btn-sm btn-outline-secondary" id="weekViewBtn">Week</button>
        <button class="btn btn-sm btn-outline-secondary" id="dayViewBtn">Day</button>
      </div>
    </div>

    <!-- Calendar Grid -->
    <div class="row border text-center fw-bold">
      <div class="col border">Sun</div>
      <div class="col border">Mon</div>
      <div class="col border">Tue</div>
      <div class="col border">Wed</div>
      <div class="col border">Thu</div>
      <div class="col border">Fri</div>
      <div class="col border">Sat</div>
    </div>

    <div id="calendarGrid"></div>
  </div>
</div>
  <script>
    // Dummy data for appointments
    const appointments = {
      "2024-05-01": 5,
      "2024-05-02": 9,
      "2024-05-03": 12,
      "2024-05-04": 9,
      "2024-05-05": 7,
      "2024-05-06": 16,
      "2024-05-07": 9,
      "2024-05-08": 20,
      "2024-05-09": 11,
      "2024-05-10": 3,
      "2024-05-11": 9,
      "2024-05-12": 6,
      "2024-05-13": 18,
      "2024-05-14": 4,
      "2024-05-15": 5,
      "2024-05-16": 5,
      "2024-05-17": 9,
      "2024-05-18": 12,
    };

    // Calendar state
    let currentDate = new Date();
    let currentView = 'month'; // Only month view implemented

    function updateMonthLabel() {
      const monthLabel = document.getElementById("monthLabel");
      const options = { month: 'long', year: 'numeric' };
      monthLabel.textContent = currentDate.toLocaleDateString(undefined, options);
    }

    function generateCalendar() {
      const calendarGrid = document.getElementById("calendarGrid");
      calendarGrid.innerHTML = "";

      let year = currentDate.getFullYear();
      let month = currentDate.getMonth();

      // Today's date for highlighting
      const today = new Date();
      const todayYear = today.getFullYear();
      const todayMonth = today.getMonth();
      const todayDate = today.getDate();

      // First day of the month
      let firstDay = new Date(year, month, 1).getDay();
      // Number of days in the month
      let daysInMonth = new Date(year, month + 1, 0).getDate();

      let date = 1;
      for (let week = 0; week < 6; week++) {
        const row = document.createElement("div");
        row.className = "row";

        for (let day = 0; day < 7; day++) {
          const col = document.createElement("div");
          col.className = "col day";
          if (week === 0 && day < firstDay) {
            col.innerHTML = "";
          } else if (date <= daysInMonth) {
            // Check if this is today
            let isToday = (year === todayYear && month === todayMonth && date === todayDate);
            col.innerHTML = `<div class="day-number${isToday ? ' today' : ''}">${date}</div>`;
            let key = `${year}-${String(month+1).padStart(2,"0")}-${String(date).padStart(2,"0")}`;
            if (appointments[key]) {
              // Always show appointment box
              col.innerHTML += `<div class="appointment-box">${appointments[key]} Appointment${appointments[key]>1?'s':''}</div>`;
            }
            date++;
          }
          row.appendChild(col);
        }
        calendarGrid.appendChild(row);
        if (date > daysInMonth) break;
      }
    }

    function refreshCalendar() {
      updateMonthLabel();
      generateCalendar();
    }

    // Navigation
    document.getElementById("prevMonthBtn").onclick = function() {
      currentDate.setMonth(currentDate.getMonth() - 1);
      refreshCalendar();
    };
    document.getElementById("nextMonthBtn").onclick = function() {
      currentDate.setMonth(currentDate.getMonth() + 1);
      refreshCalendar();
    };
    document.getElementById("prevYearBtn").onclick = function() {
      currentDate.setFullYear(currentDate.getFullYear() - 1);
      refreshCalendar();
    };
    document.getElementById("nextYearBtn").onclick = function() {
      currentDate.setFullYear(currentDate.getFullYear() + 1);
      refreshCalendar();
    };
    document.getElementById("todayBtn").onclick = function() {
      currentDate = new Date();
      refreshCalendar();
    };

    // View mode buttons (only Month active)
    document.getElementById("monthViewBtn").onclick = function() {
      currentView = 'month';
      this.classList.add("btn-primary");
      this.classList.remove("btn-outline-secondary");
      document.getElementById("weekViewBtn").classList.remove("btn-primary");
      document.getElementById("weekViewBtn").classList.add("btn-outline-secondary");
      document.getElementById("dayViewBtn").classList.remove("btn-primary");
      document.getElementById("dayViewBtn").classList.add("btn-outline-secondary");
      refreshCalendar();
    };
    document.getElementById("weekViewBtn").onclick = function() {
      // Only visual toggle, not implemented
      this.classList.add("btn-primary");
      this.classList.remove("btn-outline-secondary");
      document.getElementById("monthViewBtn").classList.remove("btn-primary");
      document.getElementById("monthViewBtn").classList.add("btn-outline-secondary");
      document.getElementById("dayViewBtn").classList.remove("btn-primary");
      document.getElementById("dayViewBtn").classList.add("btn-outline-secondary");
    };
    document.getElementById("dayViewBtn").onclick = function() {
      // Only visual toggle, not implemented
      this.classList.add("btn-primary");
      this.classList.remove("btn-outline-secondary");
      document.getElementById("monthViewBtn").classList.remove("btn-primary");
      document.getElementById("monthViewBtn").classList.add("btn-outline-secondary");
      document.getElementById("weekViewBtn").classList.remove("btn-primary");
      document.getElementById("weekViewBtn").classList.add("btn-outline-secondary");
    };

    // Initial render
    refreshCalendar();
  </script>


      <?php include('footer.php'); ?>