<?php
require 'config.php';

if (isset($_GET['action'], $_GET['id'])) {
  $allowed = ['Pending','Confirmed','Cancelled'];
  if (in_array($_GET['action'],$allowed)) {
    $q=$pdo->prepare("UPDATE appointments SET status=? WHERE id=?");
    $q->execute([$_GET['action'],(int)$_GET['id']]);
  }
  header("Location: list_appointments.php");
  exit;
}

$sql="SELECT a.*, d.name as doctor_name, d.specialization FROM appointments a
JOIN doctors d ON a.doctor_id=d.id ORDER BY appointment_date DESC, appointment_time DESC";
$data=$pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Panel | Clinic</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="#">Clinic Admin</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="index.php" class="nav-link">Book Appointment</a></li>
        <li class="nav-item"><a href="list_appointments.php" class="nav-link active">Admin Panel</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="card shadow border-0">
    <div class="card-body">
      <h3 class="mb-4 text-center text-primary">Appointments List</h3>

      <div class="table-responsive">
        <table class="table table-striped align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th><th>Patient</th><th>Email</th><th>Phone</th>
              <th>Doctor</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach($data as $a): ?>
            <tr>
              <td><?=$a['id']?></td>
              <td><?=$a['patient_name']?></td>
              <td><?=$a['email']?></td>
              <td><?=$a['phone']?></td>
              <td><?=$a['doctor_name']?> (<?=$a['specialization']?>)</td>
              <td><?=$a['appointment_date']?></td>
              <td><?=$a['appointment_time']?></td>
              <td>
                <?php if($a['status']=='Confirmed'): ?>
                  <span class="badge bg-success"><?=$a['status']?></span>
                <?php elseif($a['status']=='Cancelled'): ?>
                  <span class="badge bg-danger"><?=$a['status']?></span>
                <?php else: ?>
                  <span class="badge bg-warning text-dark"><?=$a['status']?></span>
                <?php endif; ?>
              </td>
              <td>
                <a href="?id=<?=$a['id']?>&action=Confirmed" class="btn btn-sm btn-success">Confirm</a>
                <a href="?id=<?=$a['id']?>&action=Cancelled" class="btn btn-sm btn-danger">Cancel</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
</body>
</html>
