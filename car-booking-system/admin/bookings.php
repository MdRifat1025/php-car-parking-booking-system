<?php
include '../config.php';
if(!is_logged_in() || !is_admin()) redirect('../index.php');

// Delete booking
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    // Reset slot status first
    $booking = $conn->query("SELECT * FROM bookings WHERE id=$id")->fetch_assoc();
    $conn->query("UPDATE parking_slots SET status='available' WHERE id=".$booking['slot_id']);
    $conn->query("DELETE FROM bookings WHERE id=$id");
    redirect('bookings.php');
}

// Edit booking
if(isset($_GET['edit'])){
    $edit_id = $_GET['edit'];
    $edit_booking = $conn->query("SELECT * FROM bookings WHERE id=$edit_id")->fetch_assoc();
    $slots = $conn->query("SELECT * FROM parking_slots");
}

// Update booking
if(isset($_POST['update'])){
    $booking_id = $_POST['booking_id'];
    $new_slot = $_POST['slot_id'];

    // Get old slot and mark it available
    $old_booking = $conn->query("SELECT * FROM bookings WHERE id=$booking_id")->fetch_assoc();
    $conn->query("UPDATE parking_slots SET status='available' WHERE id=".$old_booking['slot_id']);

    // Update booking to new slot
    $conn->query("UPDATE bookings SET slot_id=$new_slot WHERE id=$booking_id");

    // Mark new slot booked
    $conn->query("UPDATE parking_slots SET status='booked' WHERE id=$new_slot");

    redirect('bookings.php');
}

// Get all bookings with user and slot names
$bookings = $conn->query("SELECT b.id, u.name AS user_name, s.slot_name, b.booking_time, b.slot_id
                          FROM bookings b
                          JOIN users u ON b.user_id=u.id
                          JOIN parking_slots s ON b.slot_id=s.id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h3>All Bookings</h3>

<?php if(isset($edit_booking)): ?>
<div class="card mb-3 p-3">
<h5>Edit Booking</h5>
<form method="post">
<input type="hidden" name="booking_id" value="<?= $edit_booking['id'] ?>">
<div class="mb-2">
<select name="slot_id" class="form-select" required>
<?php while($s=$slots->fetch_assoc()): ?>
<option value="<?= $s['id'] ?>" <?= $s['id']==$edit_booking['slot_id']?'selected':'' ?>
<?= $s['status']=='booked' && $s['id']!=$edit_booking['slot_id']?'disabled':'' ?>>
<?= $s['slot_name'] ?> (<?= $s['status'] ?>)</option>
<?php endwhile; ?>
</select>
</div>
<button name="update" class="btn btn-success">Update Booking</button>
<a href="bookings.php" class="btn btn-secondary">Cancel</a>
</form>
</div>
<?php endif; ?>

<table class="table table-bordered">
<tr><th>ID</th><th>User</th><th>Slot</th><th>Booking Time</th><th>Action</th></tr>
<?php while($b=$bookings->fetch_assoc()): ?>
<tr>
<td><?= $b['id'] ?></td>
<td><?= $b['user_name'] ?></td>
<td><?= $b['slot_name'] ?></td>
<td><?= $b['booking_time'] ?></td>
<td>
<a href="?edit=<?= $b['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
<a href="?delete=<?= $b['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>

