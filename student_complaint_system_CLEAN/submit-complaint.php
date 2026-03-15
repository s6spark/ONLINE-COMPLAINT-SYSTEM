<?php
include 'includes/config.php';

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: student-login.php');
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_SESSION['student_id'];
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    if (empty($category) || empty($subject) || empty($description)) {
        $error = 'All fields are required!';
    } else {
        // Handle file upload (optional)
        $file_name = NULL;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
            $allowed = array('jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx');
            $filename = $_FILES['attachment']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $new_filename = time() . '_' . $filename;
                $upload_path = 'uploads/' . $new_filename;
                
                if (move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path)) {
                    $file_name = $new_filename;
                }
            }
        }
        
        // Insert complaint
        $insert_query = "INSERT INTO complaints (student_id, category, subject, description, file_attachment) 
                        VALUES ($student_id, '$category', '$subject', '$description', " . 
                        ($file_name ? "'$file_name'" : "NULL") . ")";
        
        if (mysqli_query($conn, $insert_query)) {
            $message = 'Complaint submitted successfully!';
            header("refresh:2;url=student-dashboard.php");
        } else {
            $error = 'Failed to submit complaint. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📝 Submit New Complaint</h1>
            <div class="user-info">
                <a href="student-dashboard.php" class="btn-logout">← Back to Dashboard</a>
                <a href="student-logout.php" class="btn-logout">Logout</a>
            </div>
        </div>

        <div class="login-container" style="max-width: 600px;">
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Complaint Category *</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="Lab">Lab Issue</option>
                        <option value="Hostel">Hostel Issue</option>
                        <option value="Bus">Bus/Transport Issue</option>
                        <option value="Canteen">Canteen Issue</option>
                        <option value="Restroom">Restroom Issue</option>
                        <option value="Library">Library Issue</option>
                        <option value="Staff">Staff Related</option>
                        <option value="Infrastructure">Infrastructure</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Subject *</label>
                    <input type="text" name="subject" placeholder="Brief subject of your complaint" required>
                </div>

                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" placeholder="Describe your complaint in detail..." required></textarea>
                </div>

                <div class="form-group">
                    <label>Attachment (Optional)</label>
                    <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                    <small style="color: #666; display: block; margin-top: 5px;">
                        Allowed: JPG, PNG, PDF, DOC, DOCX (Max 5MB)
                    </small>
                </div>

                <button type="submit" class="btn-primary">Submit Complaint</button>
            </form>
        </div>
    </div>
</body>
</html>
