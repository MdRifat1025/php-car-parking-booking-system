<?php
include '../config.php';
if(!is_logged_in() || !is_admin()) redirect('../index.php');

// Add slot
if(isset($_POST['add'])){
    $name=$_POST['slot_name'];
    $conn->query("INSERT INTO parking_slots(slot_name) VALUES('$name')");
    redirect('manage_slots.php');
}

// Update slot
if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['slot_name'];
    $status=$_POST['status'];
    $conn->query("UPDATE parking_slots SET slot_name='$name', status='$status' WHERE id=$id");
    redirect('manage_slots.php');
}

// Delete slot
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $conn->query("DELETE FROM parking_slots WHERE id=$id");
    redirect('manage_slots.php');
}

// Fetch all slots
$slots=$conn->query("SELECT * FROM parking_slots");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Slots</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h3>Parking Slots</h3>

<!-- Add new slot -->
<form method="post" class="mb-3">
<div class="input-group">
<input type="text" name="slot_name" class="form-control" placeholder="Slot Name" required>
<button class="btn btn-primary" name="add">Add Slot</button>
</div>
</form>

<!-- Slots table -->
<table class="table table-bordered">
<tr><th>ID</th><th>Slot Name</th><th>Status</th><th>Action</th></tr>

<?php while($s=$slots->fetch_assoc()): ?>
<tr>
<td><?= $s['id'] ?></td>

<!-- Inline edit form -->
<form method="post">
<td>
<input type="hidden" name="id" value="<?= $s['id'] ?>">
<input type="text" name="slot_name" value="<?= $s['slot_name'] ?>" class="form-control" required>
</td>
<td>
<select name="status" class="form-select" required>
<option value="available" <?= $s['status']=='available'?'selected':'' ?>>Available</option>
<option value="booked" <?= $s['status']=='booked'?'selected':'' ?>>Booked</option>
</select>
</td>
<td>
<button type="submit" name="update" class="btn btn-success btn-sm">Update</button>
<a href="?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</form>
</tr>
<?php endwhile; ?>
</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>

