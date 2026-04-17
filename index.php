<?php include 'db.php'; ?>

<?php
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms"));
$vacant = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms WHERE status='vacant'"));
$allocated = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms WHERE status='allocated'"));
$maintenance = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms WHERE status='maintenance'"));

$paid = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM payments WHERE status='paid'"));
$unpaid = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM payments WHERE status='unpaid'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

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
    margin:15px 0;
    text-decoration:none;
}

/* Cards */
.card-box {
    border-radius:10px;
    color:white;
    padding:20px;
    font-weight:bold;
}
.blue { background:#4e73df; }
.purple { background:#9b59b6; }
.green { background:#1cc88a; }
.orange { background:#f6c23e; }
.red { background:#e74a3b; }

/* Section box */
.section {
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
    <a href="#">Dashboard</a>
    <a href="add_room.php">Room Booking</a>
    <a href="booking.php">Booked Room</a>
    <a href="add_guest.php">Guest</a>
    <a href="rules.php">Rules</a>
</div>

<!-- Main -->
<div class="col-md-10 p-4">

<h3>ROOM DATA</h3>

<div class="row">
    <div class="col-md-3"><div class="card-box blue">Total Rooms<br><?php echo $total; ?></div></div>
    <div class="col-md-3"><div class="card-box purple">Vacant Rooms<br><?php echo $vacant; ?></div></div>
    <div class="col-md-3"><div class="card-box green">Allocated Rooms<br><?php echo $allocated; ?></div></div>
    <div class="col-md-3"><div class="card-box orange">Maintenance Rooms<br><?php echo $maintenance; ?></div></div>
</div>

<!-- Filter Section -->
<div class="section">
    <h5>Filter Payment Data</h5>
    <form class="row">
        <div class="col-md-3">
            <input type="date" class="form-control">
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Filter</button>
        </div>
    </form>
</div>

<!-- Payment Data -->
<h3 class="mt-4">PAYMENT DATA</h3>

<div class="row">
    <div class="col-md-3"><div class="card-box green">Paid Amount<br><?php echo $paid; ?></div></div>
    <div class="col-md-3"><div class="card-box red">Unpaid Amount<br><?php echo $unpaid; ?></div></div>
    <div class="col-md-3"><div class="card-box orange">Advance Amount<br>0</div></div>
    <div class="col-md-3"><div class="card-box blue">Actual Charges<br><?php echo $paid + $unpaid; ?></div></div>
</div>

</div>
</div>
</div>

</body>
</html>