<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Hostel Timetable</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6f9; }

.sidebar {
    height:100vh;
    background:#343a40;
    color:white;
    padding:20px;
}
.sidebar a {
    color:white;
    display:block;
    margin:10px 0;
    text-decoration:none;
}

.box {
    background:white;
    padding:20px;
    border-radius:10px;
    margin-top:20px;
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar">
    <h4>Hostel System</h4>
    <a href="index.php">Dashboard</a>
    <a href="booking.php">Room Booking</a>
    <a href="add_guest.php">Guest</a>
    <a href="add_room.php">Room</a>
    <a href="rules.php">Rules</a>
</div>

<!-- Main -->
<div class="col-md-10 p-4">

<h3>Hostel Daily Timetable</h3>

<div class="box">

<table class="table table-bordered text-center">

<tr class="table-dark">
    <th>Activity</th>
    <th>Time</th>
</tr>

<tr>
    <td>Wake Up</td>
    <td>6:00 AM</td>
</tr>

<tr>
    <td>Bath Time</td>
    <td>6:30 AM – 7:30 AM</td>
</tr>

<tr>
    <td>Breakfast</td>
    <td>8:00 AM – 9:00 AM</td>
</tr>

<tr>
    <td>Study Time</td>
    <td>7:00 PM – 9:00 PM</td>
</tr>

<tr>
    <td>WiFi / Mobile</td>
    <td>6:00 PM – 10:00 PM</td>
</tr>

<tr>
    <td>Dinner</td>
    <td>8:30 PM – 9:30 PM</td>
</tr>

<tr>
    <td>Sleep Time</td>
    <td>10:30 PM</td>
</tr>

</table>

</div>

</div>
</div>
</div>

</body>
</html>