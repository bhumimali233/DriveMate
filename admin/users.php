<?php
include '../db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Drive Mate Admin</title>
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
    <div class="card shadow p-4">
        <h2 class="text-center mb-4">Registered Users</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $sql = "SELECT * FROM users";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)){
            ?>

                <tr>
                    <td><?php echo $row['user_id']; ?></td>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['phone']; ?></td>
                </tr>

            <?php } ?>

            </tbody>
        </table>
    </div>
</div>

</body>
</html>