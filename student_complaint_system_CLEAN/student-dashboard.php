<?php
include 'includes/config.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: student-login.php');
    exit();
}

$student_id = $_SESSION['student_id'];

// Get statistics
$total_query = "SELECT COUNT(*) as total FROM complaints WHERE student_id = $student_id";
$total_result = mysqli_query($conn, $total_query);
$total_complaints = mysqli_fetch_assoc($total_result)['total'];

$pending_query = "SELECT COUNT(*) as total FROM complaints WHERE student_id = $student_id AND status = 'Pending'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_complaints = mysqli_fetch_assoc($pending_result)['total'];

$progress_query = "SELECT COUNT(*) as total FROM complaints WHERE student_id = $student_id AND status = 'In Progress'";
$progress_result = mysqli_query($conn, $progress_query);
$progress_complaints = mysqli_fetch_assoc($progress_result)['total'];

$solved_query = "SELECT COUNT(*) as total FROM complaints WHERE student_id = $student_id AND status = 'Solved'";
$solved_result = mysqli_query($conn, $solved_query);
$solved_complaints = mysqli_fetch_assoc($solved_result)['total'];

// Get recent complaints
$complaints_query = "SELECT * FROM complaints WHERE student_id = $student_id ORDER BY submitted_date DESC LIMIT 10";
$complaints_result = mysqli_query($conn, $complaints_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Student Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['student_name']; ?></span>
                <span>(<?php echo $_SESSION['student_department']; ?>)</span>
                <a href="student-logout.php" class="btn-logout">Logout</a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="dashboard-cards">
            <div class="stat-card">
                <h3><?php echo $total_complaints; ?></h3>
                <p>Total Complaints</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $pending_complaints; ?></h3>
                <p>Pending</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $progress_complaints; ?></h3>
                <p>In Progress</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $solved_complaints; ?></h3>
                <p>Solved</p>
            </div>
        </div>

        <!-- Complaints Table -->
        <div class="table-container">
            <div class="table-header">
                <h2>My Complaints</h2>
                <a href="submit-complaint.php" class="btn-add">+ New Complaint</a>
            </div>

            <?php if (mysqli_num_rows($complaints_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Submitted Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($complaints_result)): ?>
                            <tr>
                                <td>#<?php echo $row['complaint_id']; ?></td>
                                <td><?php echo $row['category']; ?></td>
                                <td><?php echo $row['subject']; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $row['status'])); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d-M-Y', strtotime($row['submitted_date'])); ?></td>
                                <td>
                                    <a href="view-complaint.php?id=<?php echo $row['complaint_id']; ?>" class="btn-view">View</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">
                    No complaints found. Click "New Complaint" to submit your first complaint.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
