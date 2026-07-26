<?php
include("includes/auth.php");
include("includes/db.php");

include("header.php");
include("sidebar.php");

// Search
$search = "";

if(isset($_GET['search']) && !empty(trim($_GET['search']))){

    $search = mysqli_real_escape_string($con, trim($_GET['search']));

    $query = "SELECT * FROM user
              WHERE user_name LIKE '%$search%'
              OR email LIKE '%$search%'
              OR phone LIKE '%$search%'
              ORDER BY user_id DESC";

}else{

    $query = "SELECT * FROM user ORDER BY user_id DESC";

}

$result = mysqli_query($con,$query);
?>

<div class="main-content">

<div class="container-fluid">

<?php
if(isset($_GET['msg']) && $_GET['msg']=="deleted"){
?>
<div class="alert alert-success alert-dismissible fade show">

User deleted successfully.

<button class="btn-close" data-bs-dismiss="alert"></button>

</div>
<?php } ?>

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="fw-bold">
<i class="bi bi-people-fill"></i>
Users
</h2>

</div>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search User..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-dark">

<i class="bi bi-search"></i>

Search

</button>

<?php if($search!=""){ ?>

<a href="users.php" class="btn btn-secondary">

Reset

</a>

<?php } ?>

</div>

</form>

<div class="card shadow border-0">

<div class="card-body table-responsive">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Address</th>

<th width="180">Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo htmlspecialchars($row['user_name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo htmlspecialchars($row['addres']); ?></td>

<td>

<a href="edit_user.php?id=<?php echo $row['user_id']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

Edit

</a>

<a href="delete_user.php?id=<?php echo $row['user_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirmDelete('Delete this user?')">

<i class="bi bi-trash"></i>

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6" class="text-center text-danger py-4">

No Users Found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include("footer.php"); ?>