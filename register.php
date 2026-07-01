<?php
include("config/db.php");

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "student";

   
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $error = "Email already exists!";
    } else {

        $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        $stmt->execute();

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Smart Campus</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>


.bg-video {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -2;
}


.overlay {
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    z-index: -1;
}


.card {
    background: rgba(255,255,255,0.92);
    border-radius: 18px;
    padding: 25px;
    backdrop-filter: blur(10px);
    box-shadow: 0 0 30px rgba(0,0,0,0.4);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0 40px rgba(30,144,255,0.6);
}


input {
    border-radius: 10px !important;
}


.btn-success {
    background: #1e90ff;
    border: none;
    box-shadow: 0 0 10px #1e90ff;
}

.btn-success:hover {
    box-shadow: 0 0 20px #1e90ff;
}

</style>

</head>

<body>


<video autoplay muted loop playsinline class="bg-video">
    <source src="videos/campus.mp4" type="video/mp4">
</video>


<div class="overlay"></div>

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card" style="width: 400px; z-index:2;">

<h3 class="text-center mb-3">Student Registration</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-3" placeholder="Full Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="register" class="btn btn-success w-100">Register</button>

</form>

<p class="text-center mt-3">
Already have account? <a href="login.php">Login</a>
</p>

</div>
</div>

</body>
</html>