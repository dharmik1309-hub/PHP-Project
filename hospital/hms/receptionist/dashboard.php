<?php
session_start();
if(!isset($_SESSION['receptionistid'])) {
    header("location: ../receptionist-login.php");
}
?>

<h1>Welcome Receptionist</h1>

<ul>
    <li><a href="add-patient.php">Add Patient</a></li>
    <li><a href="book-appointment.php">Book Appointment</a></li>
    <li><a href="manage-patient.php">Manage Patients</a></li>
</ul>