<?php
include '../includes/config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$complaint_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch complaint with student details
$query = "SELECT c.*, s.name as student_name, s.department, s.email, s.phone 
          FROM complaints c 
          JOIN students s ON c.student_id = s.student_id 
          WHERE c.complaint_id = $complaint_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$complaint = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Complaint #<?php echo $complaint_id; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .detail-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .detail-section {
            margin-bottom: 30px;
        }
        .detail-section h3 {
            color: #667eea;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        .detail-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            padding: 12px 0;
            border-bottom: 1px solid #f5f5f5;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #333;
        }
        .detail-value {
            color: #666;
        }
        .remark-box {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📋 Complaint Details</h1>
            <div class="user-info">
                <a href="dashboard.php" class="btn-logout">← Back to Dashboard</a>
                <a href="update-complaint.php?id=<?php echo $complaint_id; ?>" class="btn-add">Update Status</a>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>

        <div class="detail-box">
            <h2 style="color: #667eea; margin-bottom: 20px;">Complaint #<?php echo $complaint['complaint_id']; ?></h2>

            <!-- Student Information -->
            <div class="detail-section">
                <h3>👤 Student Information</h3>
                <div class="detail-row">
                    <div class="detail-label">Student Name:</div>
                    <div class="detail-value"><?php echo $complaint['student_name']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Department:</div>
                    <div class="detail-value"><?php echo $complaint['department']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email:</div>
                    <div class="detail-value"><?php echo $complaint['email']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Phone:</div>
                    <div class="detail-value"><?php echo $complaint['phone']; ?></div>
                </div>
            </div>

            <!-- Complaint Details -->
            <div class="detail-section">
                <h3>📝 Complaint Details</h3>
                <div class="detail-row">
                    <div class="detail-label">Category:</div>
                    <div class="detail-value"><?php echo $complaint['category']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Subject:</div>
                    <div class="detail-value"><?php echo $complaint['subject']; ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Description:</div>
                    <div class="detail-value"><?php echo nl2br($complaint['description']); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status:</div>
                    <div class="detail-value">
                        <span class="status-badge status-<?php echo strtolower(str_replace(' ', '', $complaint['status'])); ?>">
                            <?php echo $complaint['status']; ?>
                        </span>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Submitted Date:</div>
                    <div class="detail-value"><?php echo date('d-M-Y h:i A', strtotime($complaint['submitted_date'])); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Last Updated:</div>
                    <div class="detail-value"><?php echo date('d-M-Y h:i A', strtotime($complaint['updated_date'])); ?></div>
                </div>

                <?php if ($complaint['file_attachment']): ?>
                <div class="detail-row">
                    <div class="detail-label">Attachment:</div>
                    <div class="detail-value">
                        <a href="../uploads/<?php echo $complaint['file_attachment']; ?>" target="_blank" 
                           style="color: #667eea; text-decoration: none;">
                            📎 View Attachment
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Admin Remark -->
            <?php if ($complaint['admin_remark']): ?>
            <div class="detail-section">
                <h3>💬 Admin Remark</h3>
                <div class="remark-box">
                    <?php echo nl2br($complaint['admin_remark']); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
