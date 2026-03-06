<?php
session_start();
include "db.php";

// Only admin can access
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    header("Location: index.php");
    exit;
}

if (isset($_POST['save'])) {

    $title  = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $price  = $_POST['price'];

    // image
    $imageName = $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];

    // upload folder
    move_uploaded_file($tmpName, "uploads/" . $imageName);

    // database insert
    $sql = "INSERT INTO books (title, author, price, image)
            VALUES ('$title','$author','$price','$imageName')";

    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 bg-white p-4 shadow rounded">

            <h2 class="text-center mb-4">Add New Book</h2>

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Book Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter book title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" placeholder="Enter author name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="Enter price" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Book Image</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="save" class="btn btn-success">Save Book</button>
                    <a href="index.php" class="btn btn-primary">View Books</a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
