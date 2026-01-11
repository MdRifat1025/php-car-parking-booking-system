<?php
include 'config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $role=$_POST['role'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);

    if(!in_array($role,['user','admin'])) $role='user';

    $stmt=$conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$password,$role);

    if($stmt->execute()) echo "Registered successfully! <a href='index.php'>Login</a>";
    else echo "Error: ".$conn->error;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6 bg-white p-4 rounded shadow">
<h3 class="text-center mb-4">Register</h3>
<form method="post">
<div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
<div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label>Role</label>
<select name="role" class="form-select" required>
<option value="user">User</option>
<option value="admin">Admin</option>
</select>
</div>
<button class="btn btn-success w-100">Register</button>
<p class="mt-2">Already have account? <a href="index.php">Login</a></p>
</form>
</div>
</div>
</div>
</body>
</html>
