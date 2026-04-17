<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Room Booking</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6f9; }

/* Sidebar */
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

/* Box */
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
</div>

<!-- Main -->
<div class="col-md-10 p-4">

<h3>Room Booking</h3>

<!-- Booking Form -->
<div class="box">
<form method="post">
<div class="row">

<div class="col-md-3">
<label>Guest ID</label>
<input type="number" name="guest" class="form-control" required>
</div>

<div class="col-md-3">
<label>Room ID</label>
<input type="number" name="room" class="form-control" required>
</div>

<div class="col-md-3">
<label>Check In</label>
<input type="date" name="in" class="form-control" required>
</div>

<div class="col-md-3">
<label>Check Out</label>
<input type="date" name="out" class="form-control" required>
</div>

</div>

<button name="submit" class="btn btn-primary mt-3">Book Room</button>
</form>
</div>

<?php
if(isset($_POST['submit'])){
    $guest = $_POST['guest'];
    $room = $_POST['room'];
    $in = $_POST['in'];
    $out = $_POST['out'];

    mysqli_query($conn, "INSERT INTO bookings(guest_id, room_id, checkin, checkout)
    VALUES('$guest','$room','$in','$out')");

    mysqli_query($conn, "UPDATE rooms SET status='allocated' WHERE id='$room'");
}
?>

<!-- Booked Rooms Table -->
<div class="box">
<h4>Booked Rooms</h4>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Guest ID</th>
    <th>Room ID</th>
    <th>Check In</th>
    <th>Check Out</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM bookings");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['guest_id']; ?></td>
    <td><?php echo $row['room_id']; ?></td>
    <td><?php echo $row['checkin']; ?></td>
    <td><?php echo $row['checkout']; ?></td>
</tr>
<?php } ?>

</table>
</div>

</div>
</div>
</div>

</body>
</html>