<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit();
}
require_once "database.php";

// Fetch total counts
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'];
$cse_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students WHERE department = 'CSE'"))['total'];
$eee_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students WHERE department = 'EEE'"))['total'];
$bba_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students WHERE department = 'BBA'"))['total'];
$civil_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students WHERE department = 'Civil'"))['total'];
$eng_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students WHERE department = 'English'"))['total'];

// Fetch latest 5 students
$recent_query = "SELECT * FROM students ORDER BY id DESC LIMIT 5";
$recent_result = mysqli_query($conn, $recent_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Student Portal</title>
    <!-- Bootstrap CSS & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3 mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-mortarboard-fill text-primary me-2"></i> SMS Portal</a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light"><i class="bi bi-person-circle me-1"></i> Welcome, Admin</span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold m-0 text-dark">System Overview</h3>
                <p class="text-muted small m-0">Real-time stats and student management analytics</p>
            </div>
            <div>
                <a href="add_student.php" class="btn btn-primary shadow-sm"><i class="bi bi-plus-circle me-1"></i> Add Student</a>
                <a href="students.php" class="btn btn-dark shadow-sm ms-2"><i class="bi bi-list-ul me-1"></i> All Students</a>
            </div>
        </div>

        <!-- Metric Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">TOTAL STUDENTS</span>
                            <h2 class="fw-bold m-0 mt-1 text-primary"><?php echo $total_students; ?></h2>
                        </div>
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">CSE DEPT</span>
                            <h2 class="fw-bold m-0 mt-1 text-success"><?php echo $cse_students; ?></h2>
                        </div>
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="bi bi-laptop"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">EEE DEPT</span>
                            <h2 class="fw-bold m-0 mt-1 text-info"><?php echo $eee_students; ?></h2>
                        </div>
                        <div class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">OTHER DEPTS</span>
                            <h2 class="fw-bold m-0 mt-1 text-warning"><?php echo ($bba_students + $civil_students + $eng_students); ?></h2>
                        </div>
                        <div class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-building"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section: Chart & Recent Students Table -->
        <div class="row g-4">
            <!-- Recent Students Preview -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i> Recently Added Students</h6>
                        <a href="students.php" class="btn btn-sm btn-link text-decoration-none p-0">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle m-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Dept</th>
                                    <th>Contact</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($recent_result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($recent_result)): ?>
                                        <tr>
                                            <td class="fw-bold text-secondary"><?php echo htmlspecialchars($row['student_name']); ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['department']); ?></span></td>
                                            <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                                            <td class="text-center">
                                                <a href="view_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> View</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-3 text-muted">No student records found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Department Chart -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 fw-bold text-dark"><i class="bi bi-pie-chart-fill me-2 text-primary"></i> Department Distribution</h6>
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div style="width: 260px; height: 260px;">
                            <canvas id="deptChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Chart Script -->
    <script>
        const ctx = document.getElementById('deptChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['CSE', 'EEE', 'BBA', 'Civil', 'English'],
                datasets: [{
                    data: [
                        <?php echo $cse_students; ?>,
                        <?php echo $eee_students; ?>,
                        <?php echo $bba_students; ?>,
                        <?php echo $civil_students; ?>,
                        <?php echo $eng_students; ?>
                    ],
                    backgroundColor: ['#198754', '#0dcaf0', '#ffc107', '#fd7e14', '#6c757d'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>

</body>
</html>