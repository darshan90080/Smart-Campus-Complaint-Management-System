<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $description = strtolower(trim($_POST['description']));
    $user_id = $_SESSION['user_id'];

    /* ---------- SMART CATEGORY ---------- */

    if(preg_match("/fan|light|bulb|electric|power/", $description)){
        $category = "Electrical";
    }
    elseif(preg_match("/wifi|internet|network|slow|connection/", $description)){
        $category = "IT";
    }
    elseif(preg_match("/water|leak|pipe|tap|drain/", $description)){
        $category = "Plumbing";
    }
    else{
        $category = "General";
    }

    /* ---------- SMART PRIORITY ---------- */

    if(preg_match("/fire|danger|urgent|shock/", $description)){
        $priority = "High";
    }
    elseif(preg_match("/not working|issue|problem/", $description)){
        $priority = "Medium";
    }
    else{
        $priority = "Low";
    }

    /* ---------- MEDIA UPLOAD ---------- */

    $mediaName = NULL;

    if(!empty($_FILES['media']['name'])){

        $mediaName = time() . "_" . $_FILES['media']['name'];
        $target = "../uploads/" . $mediaName;

        $fileType = strtolower(pathinfo($mediaName, PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','gif','mp4','mov','avi'];

        if(in_array($fileType, $allowed)){
            move_uploaded_file($_FILES['media']['tmp_name'], $target);
        } else {
            echo "Invalid file type!";
            exit();
        }
    }

    /* ---------- INSERT ---------- */

    $stmt = $conn->prepare("INSERT INTO complaints 
        (user_id, title, description, category, priority, media) 
        VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("isssss", $user_id, $title, $description, $category, $priority, $mediaName);
    $stmt->execute();

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">

<div class="container mt-4">

<!-- 🔹 TOP BAR -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Add Complaint</h3>

    <a href="dashboard.php" class="btn btn-primary">
        ↩ Dashboard
    </a>
</div>

<div class="card shadow p-4">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <input type="text" name="title" class="form-control" placeholder="Complaint Title" required>
    </div>

    <div class="mb-3">
        <textarea name="description" class="form-control" rows="4" placeholder="Describe the issue..." required></textarea>
    </div>

    <div class="mb-3">
        <label>Upload Image/Video (Optional)</label>
        <input type="file" name="media" class="form-control" accept="image/*,video/*">
    </div>

    <button name="submit" class="btn btn-success w-100">
        Submit Complaint
    </button>

</form>

</div>
</div>

</body>
</html>