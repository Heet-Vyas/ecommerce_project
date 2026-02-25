<?php session_start(); include 'includes/db.php'; include 'includes/header.php'; $u=$_SESSION['user']; ?>
<div class="container col-md-6 my-4">
<div class="card shadow p-4">
<h4 class="text-center">My Profile</h4>
<form>
<input class="form-control" value="<?php echo $u['user_name']; ?>" readonly>
<input class="form-control mt-2" value="<?php echo $u['email']; ?>" readonly>
<input class="form-control mt-2" value="<?php echo $u['addres']; ?>" readonly>
<input class="form-control mt-2" value="<?php echo $u['phone']; ?>" readonly>
</form>
</div>
</div>
<?php include 'includes/footer.php'; ?>