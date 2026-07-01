<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

/* ---------- COUNT DATA ---------- */

$total = $conn->query("SELECT COUNT(*) as count FROM complaints")->fetch_assoc()['count'];

$pending = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status='Pending'")
                ->fetch_assoc()['count'];

$resolved = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status='Resolved'")
                 ->fetch_assoc()['count'];

/* ---------- CATEGORY DATA ---------- */

$categories = [];
$catCounts = [];

$catQuery = $conn->query("SELECT category, COUNT(*) as count 
                          FROM complaints 
                          GROUP BY category");

while($row = $catQuery->fetch_assoc()){
    $categories[] = $row['category'];
    $catCounts[] = $row['count'];
}

/* ---------- PRIORITY DATA ---------- */

$priorities = [];
$priCounts = [];

$priQuery = $conn->query("SELECT priority, COUNT(*) as count 
                          FROM complaints 
                          GROUP BY priority");

while($row = $priQuery->fetch_assoc()){
    $priorities[] = $row['priority'];
    $priCounts[] = $row['count'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="../style.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Admin Dashboard</span>
        <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

<div class="row text-center">

    <div class="col-md-4">
        <div class="card bg-primary text-white p-3 shadow">
            <h5>Total Complaints</h5>
            <h2><?php echo $total; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-dark p-3 shadow">
            <h5>Pending</h5>
            <h2><?php echo $pending; ?></h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white p-3 shadow">
            <h5>Resolved</h5>
            <h2><?php echo $resolved; ?></h2>
        </div>
    </div>

</div>

<div class="mt-4">
    <a href="manage_complaints.php" class="btn btn-dark">Manage Complaints</a>
</div>

<!-- Charts Section -->

<?php if($total > 0): ?>

<div class="row mt-5">

    <div class="col-md-6">
        <div class="card p-3 shadow">
            <h5>Complaints by Category</h5>
            <canvas id="categoryChart"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 shadow">
            <h5>Complaints by Priority</h5>
            <canvas id="priorityChart"></canvas>
        </div>
    </div>

</div>

<?php else: ?>

<div class="alert alert-info mt-5">
    No complaints available to display analytics.
</div>

<?php endif; ?>

</div>

<?php if($total > 0): ?>

<script>
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($categories); ?>,
        datasets: [{
            label: 'Number of Complaints',
            data: <?php echo json_encode($catCounts); ?>,
            backgroundColor: '#0d6efd'
        }]
    }
});

new Chart(document.getElementById('priorityChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($priorities); ?>,
        datasets: [{
            data: <?php echo json_encode($priCounts); ?>
        }]
    }
});
</script>

<?php endif; ?>

</body>
</html>