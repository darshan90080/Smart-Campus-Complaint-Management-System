<?php
include("config/db.php");

if(isset($_POST['reset'])){

    $email = $_POST['email'];
    $new_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // check user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        // update password
        $update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $update->bind_param("ss", $new_password, $email);
        $update->execute();

        $success = "Password updated successfully!";
    } else {
        $error = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center vh-100">
<div class="card p-4 shadow" style="width:400px;">

<h3 class="text-center">Reset Password</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-2" placeholder="Enter Email" required>

<input type="password" name="password" class="form-control mb-2" placeholder="New Password" required>

<button name="reset" class="btn btn-success w-100">Reset Password</button>

</form>

<p class="text-center mt-2">
<a href="login.php">Back to Login</a>
</p>

</div>
</div>

</body>
</html>