<?php
include '../config.php';
if(!is_logged_in() || is_admin()) redirect('../index.php');

if(isset($_GET['slot_id'])){
    $slot_id=$_GET['slot_id'];
    $user_id=$_SESSION['user_id'];

    $slot=$conn->query("SELECT * FROM parking_slots WHERE id=$slot_id")->fetch_assoc();
    if($slot['status']=='available'){
        $conn->query("INSERT INTO bookings(user_id,slot_id) VALUES($user_id,$slot_id)");
        $conn->query("UPDATE parking_slots SET status='booked' WHERE id=$slot_id");
    }
}
redirect('dashboard.php');
?>
