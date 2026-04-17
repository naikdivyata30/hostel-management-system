<?php include 'db.php'; ?>

<h2>Payment Form</h2>

<form method="post">
<input type="number" name="amount" placeholder="Amount">
<select name="status">
    <option value="paid">Paid</option>
    <option value="unpaid">Unpaid</option>
</select>
<button name="submit">Add Payment</button>
</form>

<?php
if(isset($_POST['submit'])){
    $amount = $_POST['amount'];
    $status = $_POST['status'];

    mysqli_query($conn, "INSERT INTO payments(amount,status) VALUES('$amount','$status')");
}
?>

<hr>

<h2>Payment Data</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Amount</th>
    <th>Status</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM payments");

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['amount']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>