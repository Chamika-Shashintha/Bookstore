<?php
include "db.php";
$id = $_GET['id'];
$book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE book_id=$id"));

if (isset($_POST['update'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $price = $_POST['price'];

    $imageName = $book['image']; // default old image
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ""){
        $tmpName = $_FILES['image']['tmp_name'];
        $imageName = time() . "_" . preg_replace("/[^a-zA-Z0-9\.\-_]/","", $_FILES['image']['name']);
        move_uploaded_file($tmpName, "uploads/".$imageName);

        // delete old image
        if(file_exists("uploads/".$book['image'])){
            unlink("uploads/".$book['image']);
        }
    }

    mysqli_query($conn, "UPDATE books SET title='$title', author='$author', price='$price', image='$imageName' WHERE book_id=$id");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 bg-white p-4 shadow rounded">

            <h2 class="text-center mb-4">Edit Book</h2>

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Author</label>
                    <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $book['price']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Book Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <?php if(!empty($book['image']) && file_exists("uploads/".$book['image'])){ ?>
                        <img src="uploads/<?php echo $book['image']; ?>" width="120" class="img-thumbnail">
                    <?php } else { echo "<p>No Image</p>"; } ?>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="update" class="btn btn-success">Update Book</button>
                    <a href="index.php" class="btn btn-primary">Back to List</a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
