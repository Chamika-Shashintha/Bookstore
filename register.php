<?php
session_start();
include "db.php";

$msg = "";

// Handle form submission
if(isset($_POST['submit'])){

    // Agree checkbox validation
    if(!isset($_POST['agree'])){
        $msg = "Please agree before submitting.";
    }else{

        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];
        $role = "user"; // default role

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into database
        $sql = "INSERT INTO users (name,email,password,role)
                VALUES ('$name','$email','$hashedPassword','$role')";

        if(mysqli_query($conn,$sql)){
            $msg = "User created successfully!";
        }else{
            $msg = "Error: Email might already exist.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4 bg-white p-4 shadow rounded">    
            <h3 class="text-center mb-3">Create New Account</h3>

            <?php if($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>

            <form method="post" id="userForm">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="agree" id="agreeCheck">
                        <label class="form-check-label" id="agreeLabel" for="agreeCheck">
                            Agree
                        </label>
                    </div>
                </div>

                <div style="display: flex; gap: 138px;">
                    <button type="submit" name="submit" class="btn btn-primary">
                        Create Account
                    </button>

                    <button type="button" class="btn btn-primary"
                        onclick="window.location.href='login.php'">
                        Next
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Frontend Agree checkbox validation
document.getElementById('userForm').addEventListener('submit', function(e){
    var check = document.getElementById('agreeCheck');
    var label = document.getElementById('agreeLabel');

    if(!check.checked){
        e.preventDefault(); // stop form submit
        label.style.color = 'red';
    }
});

// remove red color when checked
document.getElementById('agreeCheck').addEventListener('change', function(){
    document.getElementById('agreeLabel').style.color = '';
});
</script>

</body>
</html>
