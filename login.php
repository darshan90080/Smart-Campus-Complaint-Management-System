<?php
session_start();
include("config/db.php");

$role = $_GET['role'] ?? ($_POST['role'] ?? 'student');

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? AND role=?");
    $stmt->bind_param("ss", $email, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $role;
            $_SESSION['name'] = $user['name'];

            if($role == 'admin'){
                header("Location: admin/dashboard.php");
            } else {
                header("Location: student/dashboard.php");
            }
            exit();

        } else {
            $error = "Invalid Password!";
        }

    } else {
        $error = ucfirst($role) . " not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Campus Login</title>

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


.active-btn {
    font-weight: bold;
    border: 2px solid white;
}

.card {
    position: relative;
    z-index: 2;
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

<div class="d-flex justify-content-end p-3" style="z-index:2; position:relative;">
    <a href="login.php?role=student" 
       class="btn btn-primary me-2 <?php if($role=='student') echo 'active-btn'; ?>">
       Student
    </a>

    <a href="login.php?role=admin" 
       class="btn btn-danger <?php if($role=='admin') echo 'active-btn'; ?>">
       Admin
    </a>
</div>

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card" style="width: 400px;">

<h3 class="text-center mb-3">
<?php echo ($role == 'admin') ? "Admin Login" : "Student Login"; ?>
</h3>

<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST">

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<input type="hidden" name="role" value="<?php echo $role; ?>">

<button type="submit" name="login" class="btn btn-success w-100">Login</button>

</form>

<p class="text-center mt-3">
<a href="register.php">Register</a> |
<a href="forgot_password.php">Forgot Password?</a>
</p>

</div>
</div>

</body>
</html>