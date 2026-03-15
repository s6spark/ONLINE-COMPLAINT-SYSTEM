<?php
include '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

// Build query with filters
$where_clause = "WHERE 1=1";
if ($status_filter) {
    $where_clause .= " AND c.status = '$status_filter'";
}
if ($category_filter) {
    $where_clause .= " AND c.category = '$category_filter'";
}

// Get statistics
$total_query = "SELECT COUNT(*) as total FROM complaints";
$total_result = mysqli_query($conn, $total_query);
$total_complaints = mysqli_fetch_assoc($total_result)['total'];

$pending_query = "SELECT COUNT(*) as total FROM complaints WHERE status = 'Pending'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_complaints = mysqli_fetch_assoc($pending_result)['total'];

$progress_query = "SELECT COUNT(*) as total FROM complaints WHERE status = 'In Progress'";
$progress_result = mysqli_query($conn, $progress_query);
$progress_complaints = mysqli_fetch_assoc($progress_result)['total'];

$solved_query = "SELECT COUNT(*) as total FROM complaints WHERE status = 'Solved'";
$solved_result = mysqli_query($conn, $solved_query);
$solved_complaints = mysqli_fetch_assoc($solved_result)['total'];

// Get complaints with student details
$complaints_query = "SELECT c.*, s.name as student_name, s.department, s.email 
                     FROM complaints c 
                     JOIN students s ON c.student_id = s.student_id 
                     $where_clause
                     ORDER BY c.submitted_date DESC";
$complaints_result = mysqli_query($conn, $complaints_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>👨‍💼 Admin Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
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

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="filter-group">
                    <div class="form-group">
                        <label>Filter by Status</label>
                        <select name="status">
                            <option value="">All Status</option>
                            <option value="Pending" <?php echo $status_filter == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="In Progress" <?php echo $status_filter == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                            <option value="Solved" <?php echo $status_filter == 'Solved' ? 'selected' : ''; ?>>Solved</option>
                            <option value="Rejected" <?php echo $status_filter == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Filter by Category</label>
                        <select name="category">
                            <option value="">All Categories</option>
                            <option value="Lab" <?php echo $category_filter == 'Lab' ? 'selected' : ''; ?>>Lab</option>
                            <option value="Hostel" <?php echo $category_filter == 'Hostel' ? 'selected' : ''; ?>>Hostel</option>
                            <option value="Bus" <?php echo $category_filter == 'Bus' ? 'selected' : ''; ?>>Bus</option>
                            <option value="Canteen" <?php echo $category_filter == 'Canteen' ? 'selected' : ''; ?>>Canteen</option>
                            <option value="Restroom" <?php echo $category_filter == 'Restroom' ? 'selected' : ''; ?>>Restroom</option>
                            <option value="Library" <?php echo $category_filter == 'Library' ? 'selected' : ''; ?>>Library</option>
                            <option value="Staff" <?php echo $category_filter == 'Staff' ? 'selected' : ''; ?>>Staff</option>
                            <option value="Infrastructure" <?php echo $category_filter == 'Infrastructure' ? 'selected' : ''; ?>>Infrastructure</option>
                            <option value="Other" <?php echo $category_filter == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn-filter">Apply Filter</button>
                    </div>

                    <div class="form-group">
                        <label>&nbsp;</label>
                        <a href="dashboard.php" class="btn-filter" style="background: #666; text-decoration: none; display: inline-block; text-align: center;">Clear</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Complaints Table -->
        <div class="table-container">
            <div class="table-header">
                <h2>All Complaints</h2>
            </div>

            <?php if (mysqli_num_rows($complaints_result) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Department</th>
                            <th>Category</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($complaints_result)): ?>
                            <tr>
                                <td>#<?php echo $row['complaint_id']; ?></td>
                                <td><?php echo $row['student_name']; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td><?php echo $row['category']; ?></td>
                                <td><?php echo substr($row['subject'], 0, 30) . '...'; ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $row['status'])); ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td><?php echo date('d-M-Y', strtotime($row['submitted_date'])); ?></td>
                                <td>
                                    <a href="view-complaint.php?id=<?php echo $row['complaint_id']; ?>" class="btn-view">View</a>
                                    <a href="update-complaint.php?id=<?php echo $row['complaint_id']; ?>" class="btn-edit">Update</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="alert alert-info">
                    No complaints found with the selected filters.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
