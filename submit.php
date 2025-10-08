<?php
require 'config.php';

function showPage($message, $success = false) {
    $alert = $success ? 'success' : 'danger';
    echo "<!doctype html><html lang='en'><head><meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    <title>Booking Result</title></head><body class='bg-light'>
    <div class='container py-5'>
      <div class='card shadow-lg border-0 mx-auto' style='max-width:600px;'>
        <div class='card-body text-center p-5'>
          <div class='alert alert-$alert'>$message</div>
          <a href='index.php' class='btn btn-primary mt-3'>Back to Booking</a>
          <a href='list_appointments.php' class='btn btn-outline-secondary mt-3 ms-2'>Admin Panel</a>
        </div>
      </div>
    </div></body></html>";
    exit;
}

$required = ['patient_name','email','phone','doctor_id','appointment_date','appointment_time'];
foreach ($required as $r) {
    if (empty($_POST[$r])) showPage("Please fill all required fields.", false);
}

$patient = trim($_POST['patient_name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$doctor = (int)$_POST['doctor_id'];
$date = $_POST['appointment_date'];
$time = $_POST['appointment_time'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) showPage("Invalid email address.");

$stmt = $pdo->prepare("SELECT COUNT(*) FROM doctors WHERE id=?");
$stmt->execute([$doctor]);
if (!$stmt->fetchColumn()) showPage("Invalid doctor selected.");

try {
    $insert = $pdo->prepare("INSERT INTO appointments (patient_name,email,phone,doctor_id,appointment_date,appointment_time,status)
    VALUES (?,?,?,?,?,?,'Pending')");
    $insert->execute([$patient,$email,$phone,$doctor,$date,$time]);
    showPage("Appointment booked successfully! We will confirm soon.", true);
} catch (Exception $e) {
    showPage("Error: " . $e->getMessage());
}
