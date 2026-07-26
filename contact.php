<?php
session_start();
include("includes/db.php");
include("includes/header.php");

$success = "";
$error = "";

if(isset($_POST['send'])){

    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $subject = mysqli_real_escape_string($con, trim($_POST['subject']));
    $message = mysqli_real_escape_string($con, trim($_POST['message']));

    if(empty($name) || empty($email) || empty($subject) || empty($message)){

        $error = "Please fill all the fields.";

    }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $error = "Please enter a valid email address.";

    }else{

        $insert = mysqli_query($con,"INSERT INTO contact(name,email,subject,message)
        VALUES('$name','$email','$subject','$message')");

        if($insert){

            $success = "Your message has been sent successfully.";

        }else{

            $error = "Unable to send message. Please try again.";

        }

    }

}
?>

<div class="container py-5">

<div class="text-center mb-5">

<h1 class="fw-bold">

Contact Us

</h1>

<p class="text-muted">

We would love to hear from you. Feel free to contact us anytime.

</p>

</div>

<?php if($success!=""){ ?>

<div class="alert alert-success">

<?php echo $success; ?>

</div>

<?php } ?>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<div class="row">

<!-- Contact Form -->

<div class="col-lg-7 mb-4">

<div class="card shadow border-0">

<div class="card-body p-4">

<h3 class="mb-4">

Send Us a Message

</h3>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Full Name

</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter Your Name"
required>

</div>

<div class="mb-3">

<label class="form-label">

Email Address

</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter Your Email"
required>

</div>

<div class="mb-3">

<label class="form-label">

Subject

</label>

<input
type="text"
name="subject"
class="form-control"
placeholder="Subject"
required>

</div>

<div class="mb-3">

<label class="form-label">

Message

</label>

<textarea
name="message"
rows="5"
class="form-control"
placeholder="Write your message..."
required></textarea>

</div>

<button
type="submit"
name="send"
class="btn btn-primary">

<i class="bi bi-send-fill"></i>

Send Message

</button>

</form>

</div>

</div>

</div>

<!-- Contact Details -->

<div class="col-lg-5">

<div class="card shadow border-0 mb-4">

<div class="card-body">

<h3>

Contact Information

</h3>

<hr>

<p>

📍 <strong>Address</strong><br>

Porbandar, Gujarat, India

</p>

<p>

📧 <strong>Email</strong><br>

support@mensfootwear.com

</p>

<p>

📞 <strong>Phone</strong><br>

+91 9876543210

</p>

<p>

🕒 <strong>Working Hours</strong><br>

Monday - Saturday<br>

9:00 AM - 6:00 PM

</p>

</div>

</div>

<div class="card shadow border-0">

<div class="card-body p-0">

<iframe
src="https://maps.google.com/maps?q=Porbandar&t=&z=13&ie=UTF8&iwloc=&output=embed"
width="100%"
height="300"
style="border:0;"
allowfullscreen=""
loading="lazy">
</iframe>

</div>

</div>

</div>

</div>

</div>

<?php include("includes/footer.php"); ?>