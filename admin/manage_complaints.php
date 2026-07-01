<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

/* ---------- RESOLVE ---------- */
if (isset($_GET['resolve'])) {
    $id = $_GET['resolve'];

    $stmt = $conn->prepare("UPDATE complaints SET status='resolved' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_complaints.php");
    exit();
}

/* ---------- DELETE ---------- */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // get media file
    $stmt = $conn->prepare("SELECT media FROM complaints WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    // delete file
    if ($data && !empty($data['media'])) {
        $filePath = "../uploads/" . $data['media'];

        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // delete complaint
    $stmt = $conn->prepare("DELETE FROM complaints WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_complaints.php");
    exit();
}

/* ---------- SEARCH ---------- */
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);

    $stmt = $conn->prepare("
        SELECT complaints.*, users.name
        FROM complaints
        JOIN users ON complaints.user_id = users.id
        WHERE users.name LIKE ?
        OR complaints.title LIKE ?
        OR complaints.description LIKE ?
        ORDER BY complaints.created_at DESC
    ");

    $like = "%".$search."%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();

} else {

    $stmt = $conn->prepare("
        SELECT complaints.*, users.name
        FROM complaints
        JOIN users ON complaints.user_id = users.id
        ORDER BY complaints.created_at DESC
    ");

    $stmt->execute();
    $result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Complaints</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- external css -->
    <link rel="stylesheet" href="../style.css?v=2">

    <style>
        .media-thumb{
            cursor:pointer;
            border-radius:8px;
        }

        td{
            vertical-align: middle;
        }

        .description-box{
            max-width:250px;
            word-wrap: break-word;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <!-- TOP -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>All Complaints</h3>

        <a href="dashboard.php" class="btn btn-primary">
            ↩ Dashboard
        </a>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="mb-3 d-flex">
        <input type="text"
               name="search"
               class="form-control me-2"
               placeholder="Search complaints..."
               value="<?php echo htmlspecialchars($search); ?>">

        <button class="btn btn-dark">Search</button>

        <a href="manage_complaints.php" class="btn btn-secondary ms-2">
            Reset
        </a>
    </form>

    <table class="table table-bordered table-striped text-center">

        <tr>
            <th>Student</th>
            <th>Title</th>
            <th>Description</th>
            <th>Category</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Action</th>
            <th>Media</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>

            <td><?php echo htmlspecialchars($row['name']); ?></td>

            <td><?php echo htmlspecialchars($row['title']); ?></td>

            <td class="description-box">
                <?php echo htmlspecialchars($row['description']); ?>
            </td>

            <td><?php echo htmlspecialchars($row['category']); ?></td>

            <td>
                <span class="badge bg-<?php
                    echo $row['priority']=="High"
                    ? "danger"
                    : ($row['priority']=="Medium" ? "warning" : "secondary");
                ?>">
                    <?php echo $row['priority']; ?>
                </span>
            </td>

            <td>
                <span class="badge bg-<?php
                    echo strtolower($row['status'])=="pending"
                    ? "warning"
                    : "success";
                ?>">
                    <?php echo ucfirst($row['status']); ?>
                </span>
            </td>

            <td>
                <?php if (strtolower($row['status'])=="pending") { ?>
                    <a href="?resolve=<?php echo $row['id']; ?>"
                       class="btn btn-success btn-sm mb-1">
                        Resolve
                    </a>
                <?php } ?>

                <br>

                <a href="?delete=<?php echo $row['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Delete this complaint permanently?');">
                    Delete
                </a>
            </td>

            <td>
                <?php
                $file = $row['media'] ?? '';
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                if (!empty($file)) {

                    if (in_array($ext, ['jpg','jpeg','png','gif'])) {
                        echo "<img src='../uploads/$file'
                                   width='80'
                                   class='media-thumb'
                                   onclick=\"openMedia('../uploads/$file','image')\">";
                    }

                    elseif (in_array($ext, ['mp4','mov','avi'])) {
                        echo "<video width='120'
                                      height='80'
                                      class='media-thumb'
                                      onclick=\"openMedia('../uploads/$file','video')\">
                                <source src='../uploads/$file'>
                              </video>";
                    }

                } else {
                    echo "No file";
                }
                ?>
            </td>

        </tr>

        <?php } ?>

    </table>

</div>


<!-- MODAL -->
<div class="modal fade" id="mediaModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Media Preview</h5>

                <button class="btn-close"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body text-center">

                <img id="modalImage"
                     class="img-fluid d-none">

                <video id="modalVideo"
                       class="w-100 d-none"
                       controls>
                </video>

            </div>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openMedia(src, type){

    let img = document.getElementById("modalImage");
    let vid = document.getElementById("modalVideo");

    if(type === "image"){
        img.src = src;
        img.classList.remove("d-none");

        vid.classList.add("d-none");
        vid.pause();

    } else {

        vid.src = src;
        vid.classList.remove("d-none");

        img.classList.add("d-none");
    }

    let modal =
        new bootstrap.Modal(
            document.getElementById("mediaModal")
        );

    modal.show();
}
</script>

</body>
</html>