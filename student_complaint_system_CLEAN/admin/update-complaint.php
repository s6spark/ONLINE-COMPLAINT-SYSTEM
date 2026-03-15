<?php
include '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$complaint_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$message = '';
$error = '';

// Fetch complaint details
$query = "SELECT c.*, s.name as student_name, s.department 
          FROM complaints c 
          JOIN students s ON c.student_id = s.student_id 
          WHERE c.complaint_id = $complaint_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$complaint = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $admin_remark = mysqli_real_escape_string($conn, $_POST['admin_remark']);
    
    $update_query = "UPDATE complaints 
                     SET status = '$status', 
                         admin_remark = '$admin_remark',
                         updated_date = NOW()
                     WHERE complaint_id = $complaint_id";
    
    if (mysqli_query($conn, $update_query)) {
        $message = 'Complaint updated successfully!';
        // Refresh complaint data
        $result = mysqli_query($conn, $query);
        $complaint = mysqli_fetch_assoc($result);
    } else {
        $error = 'Failed to update complaint!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Complaint #<?php echo $complaint_id; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .info-box {
            background: #e8f4f8;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #2196F3;
        }
        .info-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            padding: 8px 0;
        }
        .info-label {
            font-weight: 600;
            color: #333;
        }
        .info-value {
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Update Complaint</h1>
            <div class="user-info">
                <a href="view-complaint.php?id=<?php echo $complaint_id; ?>" class="btn-logout">← View Details</a>
                <a href="dashboard.php" class="btn-logout">Dashboard</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>

        <div class="login-container" style="max-width: 700px;">
            <h2 style="color: #667eea; margin-bottom: 20px;">Complaint #<?php echo $complaint_id; ?></h2>

            <!-- Complaint Info -->
            <div class="info-box">
                <div class="info-row">
                    <div class="info-label">Student:</div>
                    <div class="info-value"><?php echo $complaint['student_name']; ?> (<?php echo $complaint['department']; ?>)</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Category:</div>
                    <div class="info-value"><?php echo $complaint['category']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Subject:</div>
                    <div class="info-value"><?php echo $complaint['subject']; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Description:</div>
                    <div class="info-value"><?php echo nl2br($complaint['description']); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Current Status:</div>
                    <div class="info-value">
                        <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $complaint['status'])); ?>">
                            <?php echo $complaint['status']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Update Form -->
            <form method="POST" action="">
                <div class="form-group">
                    <label>Update Status *</label>
                    <select name="status" required>
                        <option value="Pending" <?php echo $complaint['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="In Progress" <?php echo $complaint['status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="Solved" <?php echo $complaint['status'] == 'Solved' ? 'selected' : ''; ?>>Solved</option>
                        <option value="Rejected" <?php echo $complaint['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Admin Remark *</label>
                    <textarea name="admin_remark" rows="5" placeholder="Add your remark or action taken..." required><?php echo $complaint['admin_remark']; ?></textarea>
                </div>

                <button type="submit" class="btn-primary">Update Complaint</button>
            </form>
        </div>
    </div>
</body>
</html>
