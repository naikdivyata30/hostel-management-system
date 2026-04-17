<?php
$conn = mysqli_connect("localhost", "root", "", "hostel");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Default values (important 🔥)
$room_number = '';
$room_type   = '';
$beds        = '';
$floor       = '';
$rent        = '';

// Insert data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $room_number = $_POST['room_number'] ?? '';
    $room_type   = $_POST['room_type'] ?? '';
    $beds        = $_POST['beds'] ?? '';
    $floor       = $_POST['floor'] ?? '';
    $rent        = $_POST['rent'] ?? '';

    if ($room_number != '' && $room_type != '' && $rent != '') {
    // insert query
}{

        $sql = "INSERT INTO rooms (room_number, room_type, beds, floor, rent)
                VALUES ('$room_number', '$room_type', '$beds', '$floor', '$rent')";

        mysqli_query($conn, $sql);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Room</title>
</head>
<body>

<h2>Add Room</h2>

<form method="POST">

    <input type="text" name="room_number" placeholder="Room Number" required><br><br>

    <input type="text" name="room_type" placeholder="Room Type" required><br><br>

    <input type="number" name="beds" placeholder="Beds"><br><br>

    <input type="number" name="floor" placeholder="Floor"><br><br>

    <input type="number" name="rent" placeholder="Rent" required><br><br>

    <button type="submit">Add Room</button>

</form>

<hr>

<h2>Room List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Room No</th>
        <th>Type</th>
        <th>Beds</th>
        <th>Floor</th>
        <th>Rent</th>
    </tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM rooms");

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['room_number'] ?? ''; ?></td>
<td><?php echo $row['room_type'] ?? ''; ?></td>
<td><?php echo $row['rent'] ?? ''; ?></td>
    <td><?php echo $row['floor']; ?></td>
    <td><?php echo $row['rent']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>