<?php
    $conn = mysqli_connect('localhost','root','','bookstore_db',3307);

    if(!$conn){
        die ('data base connection fail'. mysqli_connect_errno());
    } else{
        // echo"Connection succesful.";
    }
?>

