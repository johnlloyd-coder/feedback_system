<?php
session_start();
require_once('includes/config.php');
$cn = new config();
$conn = $cn->connectDB();

if(isset($_SESSION['uname'])=="") {
    header("Location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Feedback System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/dataTables.dataTables.min.css"/>
    <link rel="stylesheet" href="font/css/all.css">
    <link rel="stylesheet" href="css/settings.css">
</head>
<body>
    <div class="d-flex flex-column flex-md-row">
        <div class="sidebar text-center">
            <img src="images/rad.png" class="logo">
            <h4><?php echo $_SESSION['role'];?></h4>
            <a href="admin.php"><i class="fa fa-dashboard"></i> Dashboard</a>
            <a href="user_mngt.php"><i class="fa fa-users"></i> User Management</a>
            <a href="adminview.php"><i class="fa fa-comment-dots"></i> Feedback Management</a>
            <a href="adminreport.php"><i class="fa fa-chart-line"></i> Reports & Analytics</a>
            <a href="office.php"><i class="fa fa-industry"></i> Offices</a>
            <a href="activity_log.php"><i class="fa fa-history"></i> Activity Log</a>
            <a href="training.php"><i class="fa fa-brain"></i> Model Training</a>
            <a href="settings.php"  class="active"><i class="fa fa-gear"></i> Admin Settings</a>
            <a class="logout" role="button" id="btnLogout"><i class="fa fa-sign-out-alt"></i> Log out</a>
        </div>
        <div class="dashboard-content w-100">
            <nav class="navbar d-flex justify-content-between align-items-center">
                <button id="sidebarToggle" class="navbar-toggler" type="button" aria-label="Toggle sidebar" style="border:none;">
                    <i class="fa fa-bars fa-lg"></i>
                </button>
            </nav>
            <div class="card">
                <div class="card-header text-white fw-bold fs-5 rounded-top-3" 
                    style="background: #043D06;">
                    <i class="fa fa-gear me-2"></i> Admin Settings
                </div>
                <div class="card-body p-4">
                    <form id="adminForm">
                        <input type="hidden" name="admin_id" id="admin_id">
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fa fa-user me-2"></i>Full Name</label>
                            <input type="text" name="fullname" id="fullname" class="form-control shadow-sm rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fa fa-id-badge me-2"></i>Role</label>
                            <input type="text" name="role" id="role" class="form-control shadow-sm rounded-3" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fa fa-user-circle me-2"></i>Username</label>
                            <input type="text" name="username" id="username" class="form-control shadow-sm rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fa fa-lock me-2"></i>Old Password</label>
                            <input type="password" name="old_password" id="old_password" class="form-control shadow-sm rounded-3" placeholder="Leave blank to keep current">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fa fa-key me-2"></i>New Password</label>
                            <input type="password" name="new_password" id="new_password" class="form-control shadow-sm rounded-3" placeholder="Leave blank to keep current">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold"><i class="fa fa-keyboard me-2"></i>Confirm Password</label>
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control shadow-sm rounded-3" placeholder="Leave blank to keep current">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold shadow-sm">
                                <i class="fa fa-save me-2"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/dataTables.min.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/settings.js"></script>
</body>
</html>