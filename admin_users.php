<?php
session_start();
include "db.php";

// Only admin
if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin'){
    header("Location: index.php");
    exit;
}

$result = mysqli_query($conn,"SELECT * FROM users ORDER BY user_id DESC");

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>All Users</h3>

<table class="table table-bordered text-center">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php while($u = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= $u['user_id'] ?></td>
    <td><?= htmlspecialchars($u['name']) ?></td>
    <td><?= htmlspecialchars($u['email']) ?></td>
    <td>
        <?= $u['role']=='admin'
            ? "<span class='badge bg-danger'>Admin</span>"
            : "<span class='badge bg-primary'>User</span>" ?>
    </td>
    <td>
        <?php if($u['role']!='admin'){ ?>
            <a href="delete_user.php?id=<?= $u['user_id'] ?>"
                class="btn btn-sm btn-danger"onclick="return confirm('Delete user?')">Delete</a>

            
        <?php } ?>
    </td>
</tr>
<?php } ?>

</tbody>
</table>

<a href="index.php" class="btn btn-secondary">Back</a>
</div>

</body>
</html>
