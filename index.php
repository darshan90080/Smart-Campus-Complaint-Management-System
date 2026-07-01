<?php
session_start();

if(isset($_SESSION['role'])){

    if($_SESSION['role'] == 'admin'){
        header("Location: admin/dashboard.php");
        exit();
    }

    if($_SESSION['role'] == 'student'){
        header("Location: student/dashboard.php");
        exit();
    }

} else {
    header("Location: login.php");
    exit();
}
?>