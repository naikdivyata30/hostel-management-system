<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Guest Management</title>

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

<h3>Guest Management</h3>

<!-- Add Guest Form -->
<div class="box">
<form method="post">
<div class="row">

<div class="col-md-4">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="col-md-4">
<label>Contact</label>
<input type="text" name="contact" class="form-control" required>
</div>

</div>

<button name="submit" class="btn btn-primary mt-3">Add Guest</button>
</form>
</div>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $contact = $_POST['contact'];

    mysqli_query($conn, "INSERT INTO guests(name,contact) VALUES('$name','$contact')");
}
?>

<!-- Guest Table -->
<div class="box">
<h4>Guest List</h4>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Contact</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM guests");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['contact']; ?></td>
</tr>
<?php } ?>

</table>
</div>

</div>
</div>
</div>

</body>
</html>