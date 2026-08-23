<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
require_once "database.php";

$message = "";

if (isset($_POST["add_student"])) {
    $student_name   = $_POST["student_name"];
    $father_name    = $_POST["father_name"];
    $mother_name    = $_POST["mother_name"];
    $dob            = $_POST["dob"];
    $gender         = $_POST["gender"] ?? "";
    $blood_group    = $_POST["blood_group"];
    $contact_number = $_POST["contact_number"];
    $email          = $_POST["email"];
    $department     = $_POST["department"];
    $address        = $_POST["address"];

    if (empty($student_name) || empty($father_name) || empty($mother_name) || empty($dob) || empty($gender) || empty($blood_group) || empty($contact_number) || empty($email) || empty($department) || empty($address)) {
        $message = "<div class='alert alert-danger'>All fields are required!</div>";
    } else {
        $sql = "INSERT INTO students (student_name, father_name, mother_name, dob, gender, blood_group, contact_number, email, department, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_stmt_init($conn);
        if (mysqli_stmt_prepare($stmt, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssssssssss", $student_name, $father_name, $mother_name, $dob, $gender, $blood_group, $contact_number, $email, $department, $address);
            mysqli_stmt_execute($stmt);
            $message = "<div class='alert alert-success'>Student information added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Something went wrong. Please try again.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student | Student Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fde8e8;
            font-family: Arial, sans-serif;
            padding: 30px 15px;
        }
        .form-container {
            max-width: 650px;
            margin: 0 auto;
            background: #fde8e8;
            padding: 20px;
        }
        .form-title {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #000;
        }
        .form-row {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .form-label-custom {
            width: 35%;
            font-weight: normal;
            font-size: 16px;
            color: #000;
        }
        .form-input-custom {
            width: 65%;
        }
        .form-control, .form-select {
            border: 1px solid #777;
            border-radius: 2px;
            padding: 6px 10px;
            background-color: #fff;
        }
        .btn-submit {
            background-color: #e1e1e1;
            border: 1px solid #777;
            color: #000;
            padding: 5px 20px;
            border-radius: 3px;
        }
        .btn-submit:hover {
            background-color: #ccc;
        }
        .nav-links {
            text-align: center;
            margin-bottom: 20px;
        }
        .nav-links a {
            margin: 0 10px;
            text-decoration: none;
            color: #0d6efd;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="nav-links">
        <a href="index.php">Dashboard</a> | <a href="students.php">View All Students</a>
    </div>

    <div class="form-title">Student Registration Form</div>

    <?php echo $message; ?>

    <form action="add_student.php" method="POST">
        <div class="form-row">
            <div class="form-label-custom">Student Name :</div>
            <div class="form-input-custom"><input type="text" name="student_name" class="form-control"></div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Father's Name :</div>
            <div class="form-input-custom"><input type="text" name="father_name" class="form-control"></div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Mother's Name :</div>
            <div class="form-input-custom"><input type="text" name="mother_name" class="form-control"></div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Date of Birth :</div>
            <div class="form-input-custom"><input type="date" name="dob" class="form-control"></div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Gender :</div>
            <div class="form-input-custom">
                <input type="radio" name="gender" value="Male" id="male"> <label for="male" class="me-3">Male</label>
                <input type="radio" name="gender" value="Female" id="female"> <label for="female">Female</label>
            </div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Blood Group :</div>
            <div class="form-input-custom">
                <select name="blood_group" class="form-select">
                    <option value="">-- Select Blood Group --</option>
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Contact Number :</div>
            <div class="form-input-custom"><input type="text" name="contact_number" class="form-control"></div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Email :</div>
            <div class="form-input-custom"><input type="email" name="email" class="form-control"></div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Department :</div>
            <div class="form-input-custom">
                <select name="department" class="form-select">
                    <option value="">-- Select Department --</option>
                    <option value="CSE">CSE</option>
                    <option value="EEE">EEE</option>
                    <option value="Civil">Civil</option>
                    <option value="BBA">BBA</option>
                    <option value="English">English</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-label-custom">Address :</div>
            <div class="form-input-custom"><textarea name="address" class="form-control" rows="3"></textarea></div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" name="add_student" class="btn-submit">Add Student</button>
        </div>
    </form>
</div>

</body>
</html>