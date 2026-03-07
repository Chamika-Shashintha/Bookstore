<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['role'] == 'admin'){
    $displayName = "Admin";
}else{
    $displayName = $_SESSION['name'] ?? 'User';
}

$search = "";
if(isset($_GET['search'])) $search = $_GET['search'];

$query = "SELECT * FROM books WHERE title LIKE '%$search%'";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Store</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-sm navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="http://localhost/bookstore/index.php"> Poth Medura</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
<div class="mx-auto" style="flex: 1 1 auto; padding-top: 5px;">
    <form class="d-flex mb-3"
      method="get"
      style="justify-content: center;">
      
    <input style="width: 300px;" 
           class="form-control me-2"
           type="text" 
           name="search" 
           placeholder="Search books" 
           value="<?php echo $search; ?>">

    <button class="btn btn-outline-success" type="submit">
        Search
    </button>
    </form>  
</div>

<a href="" class="btn btn-outline-light position-relative me-3">
    <i class="bi bi-cart3"></i>
        <span class="position-absolute top-0 start-100 translate-middle ">   
        </span>
  
</a>

<div>
    <h3>
    <a href="logout.php" class="btn btn-sm btn-danger float-end">Logout</a>
   </h3>
</div>
  </div>
</nav>
    
<div class="container mt-4">
   <h3>
    Hello...!, <?php echo htmlspecialchars($displayName); ?>
   </h3><br>

    <?php if($_SESSION['role']=='admin'){ ?>
    <a href="add_book.php" class="btn btn-success mb-4">➕ Add New Book</a>
    <?php } ?>


    <?php if($_SESSION['role']=='admin'){ ?>
    <a href="admin_users.php" class="btn btn-warning float-end">
        View All Users
    </a>
    <?php } ?>

    <div class="row">
        <?php while($row=mysqli_fetch_assoc($result)){ ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <?php if(!empty($row['image']) && file_exists("uploads/".$row['image'])){ ?>
                    <img src="uploads/<?php echo $row['image']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">
                <?php }else{ ?>
                    <img src="https://via.placeholder.com/150" class="card-img-top">
                <?php } ?>
                <div class="card-body"> <br>
    <h5 class="card-title text-primary"><?php echo $row['title']; ?></h5><br>
    <p class="card-text">
        Author: <?php echo $row['author']; ?><br>
        Price: LKR <?php echo $row['price']; ?>
    </p> <br>

    <?php if($_SESSION['role']=='admin'){ ?>
        <a href="edit_book.php?id=<?php echo $row['book_id']; ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="delete_book.php?id=<?php echo $row['book_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
    <?php } ?>

     <?php if($_SESSION['role'] == 'user'){ ?>
    <a href="buy.php?id=<?php echo $row['book_id']; ?>" 
       class="btn btn-sm btn-success">
        Buy
    </a>



    <a href="add_to_cart.php?id=<?php echo $row['book_id']; ?>" 
       class="btn btn-sm btn-outline-danger mt-auto float-end">
        <i class="bi bi-cart-plus"></i> Add to Cart
    </a>
<?php } ?>
   
</div>

            </div>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>
