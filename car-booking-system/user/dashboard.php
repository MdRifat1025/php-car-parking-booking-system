<?php
include '../config.php';
if(!is_logged_in() || is_admin()) redirect('../index.php');
$slots=$conn->query("SELECT * FROM parking_slots");
$booked=$conn->query("SELECT b.id, s.slot_name, b.booking_time 
                       FROM bookings b JOIN parking_slots s ON b.slot_id=s.id
                       WHERE b.user_id=".$_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
<div class="container">
<a class="navbar-brand" href="#">User Panel</a>
<ul class="navbar-nav ms-auto">
<li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
</ul>
</div>
</nav>
<div class="container mt-4">
<h4>Available Slots</h4>
<div class="row mb-4">
<?php while($s=$slots->fetch_assoc()): ?>
<div class="col-md-3 mb-3">
<div class="card <?= $s['status']=='available'?'bg-success':'bg-secondary' ?> text-white text-center p-2">
<h5><?= $s['slot_name'] ?></h5>
<p><?= ucfirst($s['status']) ?></p>
<?php if($s['status']=='available'): ?>
<a href="book_slot.php?slot_id=<?= $s['id'] ?>" class="btn btn-light btn-sm">Book</a>
<?php endif; ?>
</div>
</div>
<?php endwhile; ?>
</div>

<h4>Your Bookings</h4>
<table class="table table-bordered">
<tr><th>ID</th><th>Slot</th><th>Booking Time</th></tr>
<?php while($b=$booked->fetch_assoc()): ?>
<tr>
<td><?= $b['id'] ?></td>
<td><?= $b['slot_name'] ?></td>
<td><?= $b['booking_time'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
