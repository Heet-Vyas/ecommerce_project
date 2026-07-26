<?php
include("includes/auth.php");
include("includes/db.php");

include("header.php");
include("sidebar.php");

$admin = $_SESSION['admin'];
?>

<div class="main-content">

<div class="container-fluid">

<div class="row">

<div class="col-lg-8 mx-auto">

<div class="card shadow border-0">

<div class="card-header bg-dark text-white">

<h3 class="mb-0">
My Profile
</h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-4 text-center">

<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
class="img-fluid rounded-circle border"
style="width:180px;height:180px;object-fit:cover;">

</div>

<div class="col-md-8">

<table class="table table-bordered">

<tr>
<th width="35%">Admin ID</th>
<td><?php echo $admin['admin_id']; ?></td>
</tr>

<tr>
<th>Name</th>
<td><?php echo $admin['admin_name']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $admin['admin_email']; ?></td>
</tr>

<tr>
<th>Password</th>
<td><?php echo $admin['admin_pass']; ?></td>
</tr>

</table>

<a href="edit_profile.php" class="btn btn-primary">
Edit Profile
</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<?php include("footer.php"); ?>