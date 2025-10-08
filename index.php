<?php
require 'config.php';
$doctors = $pdo->query("SELECT id, name, specialization FROM doctors ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Book Appointment | Clinic</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="#">Clinic</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="index.php" class="nav-link active">Book Appointment</a></li>
        <li class="nav-item"><a href="list_appointments.php" class="nav-link">Admin Panel</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="card shadow-lg border-0">
    <div class="card-body p-5">
      <h3 class="card-title mb-4 text-primary text-center">Book an Appointment</h3>

      <form action="submit.php" method="POST" class="needs-validation" novalidate>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="patient_name" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="tel" class="form-control" name="phone" required pattern="[\d\s\+\-\(\)]{6,20}">
          </div>

          <div class="col-md-6">
            <label class="form-label">Select Doctor</label>
            <select class="form-select" name="doctor_id" required>
              <option value="">Choose...</option>
              <?php foreach($doctors as $d): ?>
                <option value="<?=$d['id']?>"><?=htmlspecialchars($d['name'])?> — <?=$d['specialization']?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Appointment Date</label>
            <input type="date" class="form-control" name="appointment_date" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Appointment Time</label>
            <input type="time" class="form-control" name="appointment_time" required>
          </div>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary px-4">Book Appointment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
</body>
</html>
