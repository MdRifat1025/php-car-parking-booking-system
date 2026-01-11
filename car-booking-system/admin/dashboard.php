<?php
include '../config.php';
if(!is_logged_in() || !is_admin()) redirect('../index.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="#">Admin Panel</a>
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="manage_users.php">Users</a></li>
<li class="nav-item"><a class="nav-link" href="manage_slots.php">Slots</a></li>
<li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
<li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
</ul>
</div>
</nav>
<div class="container mt-4">
<h3>Welcome Admin</h3>
<p>Use navigation above to manage users, slots, and bookings.</p>
</div>
</body>
</html>
