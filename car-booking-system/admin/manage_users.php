<?php
include '../config.php';
if(!is_logged_in() || !is_admin()) redirect('../index.php');

if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    redirect('manage_users.php');
}

$users=$conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h3>Users List</h3>
<table class="table table-bordered">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Action</th></tr>
<?php while($u=$users->fetch_assoc()): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['name'] ?></td>
<td><?= $u['email'] ?></td>
<td><?= $u['role'] ?></td>
<td><a href="?delete=<?= $u['id'] ?>" class="btn btn-danger btn-sm">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
<a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>
