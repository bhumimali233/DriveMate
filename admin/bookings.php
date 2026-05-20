<?php
include '../db_connect.php';
?>

<?php /* Save below in a separate file: admin/bookings.php */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Bookings - Drive Mate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">Drive Mate Admin</a>
    <a href="dashboard.php" class="btn btn-outline-light">Back Dashboard</a>
  </div>
</nav>
<div class="container py-5">
  <div class="card shadow border-0 p-4 rounded-4">
    <h2 class="mb-4 text-center">Customer Bookings</h2>
    <div class="table-responsive">
      <table class="table table-striped table-hover">
         <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Car</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
<?php
$sql = "SELECT bookings.*, users.full_name, cars.car_name 
        FROM bookings
        JOIN users ON bookings.user_id = users.user_id
        JOIN cars ON bookings.car_id = cars.car_id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
?>
<tr>
    <td><?php echo $row['booking_id']; ?></td>
    <td><?php echo $row['full_name']; ?></td>
    <td><?php echo $row['car_name']; ?></td>
    <td><?php echo $row['start_date']; ?></td>
    <td><?php echo $row['end_date']; ?></td>
    <td>
        <span class="badge bg-warning">
            <?php echo $row['booking_status']; ?>
        </span>
    </td>
</tr>
<?php } ?>
</tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>