<?php
session_start();

if (isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

$error = "";

if (isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    require_once "database.php";

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

        if ($user) {
            if (password_verify($password, $user["password"])) {
                $_SESSION["user"] = "yes";
                $_SESSION["full_name"] = $user["full_name"];
                
                header("Location: index.php");
                exit();
            } else {
                $error = "Password bhul hoyeche!";
            }
        } else {
            $error = "Ei Email-e kono account paowa jayni!";
        }
        
        mysqli_stmt_close($stmt);
    } else {
        $error = "Database query error!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student Management System</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #007bff;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="card p-4 shadow-lg border-0 rounded-3" style="width: 380px;">
        <h4 class="text-center mb-3 fw-bold text-primary">User Login</h4>
        <hr class="mb-4">
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 text-center" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 fw-semibold py-2">Login</button>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">Don't have an account? <a href="registration.php" class="text-decoration-none fw-semibold">Register Here</a></small>
        </div>
    </div>

</body>
</html>