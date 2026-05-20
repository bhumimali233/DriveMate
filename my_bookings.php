<?php
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>My Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow p-4">
        <h2 class="text-center mb-4">My Bookings</h2>

        <table class="table table-bordered">
            <tr>
                <th>Booking ID</th>
                <th>Car ID</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
            </tr>

            <?php
            $sql = "SELECT * FROM bookings WHERE user_id=1";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td><?php echo $row['booking_id']; ?></td>
                <td><?php echo $row['car_id']; ?></td>
                <td><?php echo $row['start_date']; ?></td>
                <td><?php echo $row['end_date']; ?></td>
                <td><?php echo $row['booking_status']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>