<?php
session_start();
include "db.php";

/* Only admin */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}

/* Check ID */
if(!isset($_GET['id'])){
    header("Location: admin_users.php");
    exit;
}

$user_id = intval($_GET['id']);

/* Prevent deleting yourself */
if($user_id == $_SESSION['user_id']){
    header("Location: admin_users.php");
    exit;
}

/* Delete user */
mysqli_query($conn, "DELETE FROM users WHERE user_id=$user_id");

header("Location: admin_users.php");
exit;
