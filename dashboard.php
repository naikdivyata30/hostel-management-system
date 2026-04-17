<?php
include 'db.php';

$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms"));
$vacant = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms WHERE status='vacant'"));
$allocated = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms WHERE status='allocated'"));
$maintenance = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM rooms WHERE status='maintenance'"));
?>

<h2>Total Rooms: <?php echo $total; ?></h2>
<h2>Vacant Rooms: <?php echo $vacant; ?></h2>
<h2>Allocated Rooms: <?php echo $allocated; ?></h2>
<h2>Maintenance Rooms: <?php echo $maintenance; ?></h2>