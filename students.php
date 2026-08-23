<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
require_once "database.php";

// Search functionality logic
$search = "";
if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
    // Search by Name, Email, Contact Number, or Department
    $sql = "SELECT * FROM students 
            WHERE student_name LIKE ? 
               OR email LIKE ? 
               OR contact_number LIKE ? 
               OR department LIKE ? 
            ORDER BY id DESC";
    $stmt = mysqli_stmt_init($conn);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        $searchTerm = "%" . $search . "%";
        mysqli_stmt_bind_param($stmt, "ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
} else {
    // Default query: load all students
    $sql = "SELECT * FROM students ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Students | Student Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student List</h2>
        <div>
            <a href="add_student.php" class="btn btn-success me-2">+ Add Student</a>
            <a href="index.php" class="btn btn-secondary">Dashboard</a>
        </div>
    </div>

    <?php
    if (isset($_GET["msg"])) {
        echo "<div class='alert alert-success'>" . htmlspecialchars($_GET["msg"]) . "</div>";
    }
    ?>

    <!-- Search Form -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="students.php" method="GET" class="row g-2">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="Search student by Name, Email, Contact number, or Department..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                    <?php if (!empty($search)): ?>
                        <a href="students.php" class="btn btn-outline-secondary">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover m-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Department</th>
                        <th>Contact</th>
                        <th>Blood Group</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><strong><?php echo htmlspecialchars($row["student_name"]); ?></strong></td>
                                <td><?php echo htmlspecialchars($row["department"]); ?></td>
                                <td><?php echo htmlspecialchars($row["contact_number"]); ?></td>
                                <td><span class="badge bg-danger"><?php echo htmlspecialchars($row["blood_group"]); ?></span></td>
                                <td class="text-center">
                                    <a href="view_student.php?id=<?php echo $row["id"]; ?>" class="btn btn-info btn-sm text-white">View</a>
                                    <a href="edit_student.php?id=<?php echo $row["id"]; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete_student.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">No student found matching your search. <a href="students.php">Show all students</a></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>