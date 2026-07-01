<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ---------- GET COMPLAINT ---------- */
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM complaints WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    echo "Complaint not found!";
    exit();
}

$data = $result->fetch_assoc();

/* ---------- UPDATE ---------- */
if(isset($_POST['update'])){

    $title = $_POST['title'];
    $description = strtolower(trim($_POST['description']));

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

    /* ---------- MEDIA UPDATE ---------- */
    $mediaName = $data['media']; // keep old file

    if(!empty($_FILES['media']['name'])){

        // delete old file
        if(!empty($data['media'])){
            $oldFile = "../uploads/" . $data['media'];
            if(file_exists($oldFile)){
                unlink($oldFile);
            }
        }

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

    /* ---------- UPDATE QUERY ---------- */
    $stmt = $conn->prepare("UPDATE complaints 
        SET title=?, description=?, category=?, priority=?, media=? 
        WHERE id=? AND user_id=?");

    $stmt->bind_param("sssssii", $title, $description, $category, $priority, $mediaName, $id, $user_id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Complaint</title>
<link rel="stylesheet" href="../style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<!-- HEADER -->
<div class="d-flex justify-content-between mb-3">
    <h3>Edit Complaint</h3>
    <a href="dashboard.php" class="btn btn-primary"> ↩ Back</a>
</div>

<div class="card shadow p-4">

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <input type="text" name="title" class="form-control" 
               value="<?php echo $data['title']; ?>" required>
    </div>

    <div class="mb-3">
        <textarea name="description" class="form-control" rows="4" required><?php echo $data['description']; ?></textarea>
    </div>

    <div class="mb-3">
        <label>Current Media:</label><br>

        <?php
        if(!empty($data['media'])){
            $file = $data['media'];
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            if(in_array($ext, ['jpg','jpeg','png','gif'])){
                echo "<img src='../uploads/$file' width='100'>";
            } elseif(in_array($ext, ['mp4','mov','avi'])){
                echo "<video width='150' controls>
                        <source src='../uploads/$file'>
                      </video>";
            }
        } else {
            echo "No media";
        }
        ?>
    </div>

    <div class="mb-3">
        <label>Change Media (Optional)</label>
        <input type="file" name="media" class="form-control">
    </div>

    <button name="update" class="btn btn-success w-100">
        Update Complaint
    </button>

</form>

</div>
</div>

</body>
</html>