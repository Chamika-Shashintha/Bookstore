<?php
include "db.php";

$email = "admin@bookstore.com";
$plainPassword = "admin123";

// bcrypt hash
$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

$sql = "UPDATE users 
        SET password='$hashedPassword', role='admin'
        WHERE email='$email'";

if(mysqli_query($conn, $sql)){
    echo "✅ Admin password fixed correctly";
}else{
    echo "❌ Error fixing password";
}
