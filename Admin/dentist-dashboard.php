<?php include('navbar.php');
      include('light.php');
;?>
      <!-- Main Content -->
      <div class="main-content"></div>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .calendar {
      border: 1px solid #ddd;
    }
    .calendar .day {
      height: 120px;
      border: 1px solid #eee;
      padding: 5px;
      font-size: 14px;
      position: relative;
    }
    .appointment-box {
      border: 1px solid #6f42c1;
      color: #6f42c1;
      font-size: 13px;
      border-radius: 4px;
      padding: 2px 4px;
      margin-top: 5px;
      display: inline-block;
    }
    .calendar-header button {
      margin-right: 5px;
    }
  </style>
</head>
<body class="p-4">

  <div class="container">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Appointments</h3>
      <button class="btn btn-primary">Book Appointment</button>
    </div>

    <!-- Controls -->
    <div class="d-flex justify-content-between align-items-center mb-3 calendar-header">
      <div>
        <button class="btn btn-outline-secondary">&laquo;&laquo;</button>
        <button class="btn btn-outline-secondary">&laquo;</button>
        <button class="btn btn-outline-secondary">&raquo;</button>
        <button class="btn btn-outline-secondary">&raquo;&raquo;</button>
        <button class="btn btn-outline-secondary">Today</button>
      </div>
      <h5 id="monthLabel">May 2024</h5>
      <div>
        <button class="btn btn-sm btn-primary">Month</button>
        <button class="btn btn-sm btn-outline-secondary">Week</button>
        <button class="btn btn-sm btn-outline-secondary">Day</button>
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

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Dummy data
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

    function generateCalendar() {
      const calendarGrid = document.getElementById("calendarGrid");
      calendarGrid.innerHTML = "";

      let date = 1;
      for (let week = 0; week < 5; week++) {
        const row = document.createElement("div");
        row.className = "row";

        for (let day = 0; day < 7; day++) {
          const col = document.createElement("div");
          col.className = "col day";

          if (date <= 31) {
            col.innerHTML = `<div class="text-muted">${date}</div>`;
            let key = `2024-05-${String(date).padStart(2, "0")}`;
            if (appointments[key]) {
              col.innerHTML += `<div class="appointment-box">${appointments[key]} Appointments</div>`;
            }
            date++;
          }
          row.appendChild(col);
        }
        calendarGrid.appendChild(row);
      }
    }

    generateCalendar();
  </script>


      <?php include('footer.php'); ?>