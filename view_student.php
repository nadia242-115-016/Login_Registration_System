<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
require_once "database.php";

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: students.php");
    exit();
}

$id = $_GET["id"];
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_stmt_init($conn);

if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);

    if (!$student) {
        header("Location: students.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container my-5" style="max-width: 700px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="m-0">Student Full Details</h4>
            <a href="students.php" class="btn btn-light btn-sm">Back to List</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th>ID</th><td><?php echo $student["id"]; ?></td></tr>
                <tr><th>Student Name</th><td><?php echo htmlspecialchars($student["student_name"]); ?></td></tr>
                <tr><th>Father's Name</th><td><?php echo htmlspecialchars($student["father_name"]); ?></td></tr>
                <tr><th>Mother's Name</th><td><?php echo htmlspecialchars($student["mother_name"]); ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo htmlspecialchars($student["dob"]); ?></td></tr>
                <tr><th>Gender</th><td><?php echo htmlspecialchars($student["gender"]); ?></td></tr>
                <tr><th>Blood Group</th><td><?php echo htmlspecialchars($student["blood_group"]); ?></td></tr>
                <tr><th>Contact Number</th><td><?php echo htmlspecialchars($student["contact_number"]); ?></td></tr>
                <tr><th>Email</th><td><?php echo htmlspecialchars($student["email"]); ?></td></tr>
                <tr><th>Department</th><td><?php echo htmlspecialchars($student["department"]); ?></td></tr>
                <tr><th>Address</th><td><?php echo htmlspecialchars($student["address"]); ?></td></tr>
            </table>
        </div>
        <div class="card-footer text-end">
            <a href="edit_student.php?id=<?php echo $student["id"]; ?>" class="btn btn-warning">Edit Details</a>
        </div>
    </div>
</div>

</body>
</html>