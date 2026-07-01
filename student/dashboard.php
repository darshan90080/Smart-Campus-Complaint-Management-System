<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM complaints WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}

$result = $conn->query("SELECT * FROM complaints WHERE user_id=$user_id");


$total = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE user_id='$user_id'")->fetch_assoc()['count'];
$pending = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE user_id='$user_id' AND status='pending'")->fetch_assoc()['count'];
$resolved = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE user_id='$user_id' AND status='resolved'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Smart Campus Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container-fluid">
        <span class="navbar-brand">👋 <?php echo $_SESSION['name']; ?></span>
        <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

<div class="card">

<div class="d-flex justify-content-between mb-3">
    <h3>📝 My Complaints</h3>
    <a href="add_complaint.php" class="btn btn-success">+ Add</a>
</div>

<div class="mb-3">
    <span class="badge bg-primary">Total: <?php echo $total; ?></span>
    <span class="badge bg-warning text-dark">Pending: <?php echo $pending; ?></span>
    <span class="badge bg-success">Resolved: <?php echo $resolved; ?></span>
</div>

<table class="table text-center">

<tr>
<th>Title</th>
<th>Category</th>
<th>Priority</th>
<th>Status</th>
<th>Date</th>
<th>Media</th>
<th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category']; ?></td>

<td>
<span class="badge bg-<?php 
echo $row['priority']=="High"?"danger":($row['priority']=="Medium"?"warning":"secondary"); ?>">
<?php echo $row['priority']; ?>
</span>
</td>

<td>
<span class="badge bg-<?php 
echo strtolower($row['status'])=="pending"?"warning":"success"; ?>">
<?php echo ucfirst($row['status']); ?>
</span>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>
<?php
$file = $row['media'] ?? '';
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

if(!empty($file)){
    if(in_array($ext,['jpg','jpeg','png','gif'])){
        echo "<img src='../uploads/$file' width='80'>";
    } elseif(in_array($ext,['mp4','mov','avi'])){
        echo "<video width='120' height='80' controls>
                <source src='../uploads/$file'>
              </video>";
    }
} else {
    echo "No file";
}
?>
</td>

<td>
<a href="edit_complaint.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

<button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $row['id']; ?>)">
Delete
</button>
</td>

</tr>
<?php } ?>

</table>

</div>
</div>

<div class="modal fade" id="deleteModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
<h5>Delete Complaint</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body text-center">
Are you sure you want to delete?
</div>

<div class="modal-footer">
<button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<a id="deleteBtn" class="btn btn-danger">Delete</a>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function confirmDelete(id){
    document.getElementById("deleteBtn").href = "dashboard.php?delete=" + id;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>

</body>
</html>