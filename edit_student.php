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
$message = "";

if (isset($_POST["update_student"])) {
    $student_name   = $_POST["student_name"];
    $father_name    = $_POST["father_name"];
    $mother_name    = $_POST["mother_name"];
    $dob            = $_POST["dob"];
    $gender         = $_POST["gender"];
    $blood_group    = $_POST["blood_group"];
    $contact_number = $_POST["contact_number"];
    $email          = $_POST["email"];
    $department     = $_POST["department"];
    $address        = $_POST["address"];

    $sql = "UPDATE students SET student_name=?, father_name=?, mother_name=?, dob=?, gender=?, blood_group=?, contact_number=?, email=?, department=?, address=? WHERE id=?";
    $stmt = mysqli_stmt_init($conn);
    if (mysqli_stmt_prepare($stmt, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssssssssssi", $student_name, $father_name, $mother_name, $dob, $gender, $blood_group, $contact_number, $email, $department, $address, $id);
        mysqli_stmt_execute($stmt);
        header("Location: students.php?msg=Student updated successfully!");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Update failed!</div>";
    }
}

$sql = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_stmt_init($conn);
if (mysqli_stmt_prepare($stmt, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $student = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container my-5" style="max-width: 650px;">
    <div class="card shadow">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h4 class="m-0">Edit Student Information</h4>
            <a href="students.php" class="btn btn-dark btn-sm">Cancel</a>
        </div>
        <div class="card-body">
            <?php echo $message; ?>
            <form action="edit_student.php?id=<?php echo $id; ?>" method="POST">
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input type="text" name="student_name" class="form-control" value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Father's Name</label>
                    <input type="text" name="father_name" class="form-control" value="<?php echo htmlspecialchars($student['father_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mother's Name</label>
                    <input type="text" name="mother_name" class="form-control" value="<?php echo htmlspecialchars($student['mother_name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="<?php echo htmlspecialchars($student['dob']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gender</label><br>
                    <input type="radio" name="gender" value="Male" <?php if($student['gender'] == 'Male') echo 'checked'; ?>> Male
                    <input type="radio" name="gender" value="Female" <?php if($student['gender'] == 'Female') echo 'checked'; ?> class="ms-3"> Female
                </div>
                <div class="mb-3">
                    <label class="form-label">Blood Group</label>
                    <select name="blood_group" class="form-select" required>
                        <?php
                        $groups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];
                        foreach ($groups as $bg) {
                            $selected = ($student['blood_group'] == $bg) ? "selected" : "";
                            echo "<option value='$bg' $selected>$bg</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control" value="<?php echo htmlspecialchars($student['contact_number']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($student['email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <select name="department" class="form-select" required>
                        <?php
                        $depts = ["CSE", "EEE", "Civil", "BBA", "English"];
                        foreach ($depts as $dept) {
                            $selected = ($student['department'] == $dept) ? "selected" : "";
                            echo "<option value='$dept' $selected>$dept</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($student['address']); ?></textarea>
                </div>

                <button type="submit" name="update_student" class="btn btn-warning w-100">Update Student Details</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>