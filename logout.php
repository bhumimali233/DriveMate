<!-- logout.php -->
<?php
// Save as logout.php
header('Location: index.php');
exit();
?>

<!-- Add this button in navbar (login pages/admin pages as needed) -->
<a href="logout.php" class="btn btn-danger">Logout</a>