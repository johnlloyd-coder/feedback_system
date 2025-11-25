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
    <link rel="stylesheet" href="css/adminview.css">
</head>
<body>
    <div class="d-flex flex-column flex-md-row">
        <div class="sidebar text-center">
            <img src="images/rad.png" class="logo">
            <h4><?php echo $_SESSION['role'];?></h4>
            <a href="admin.php"><i class="fa fa-dashboard"></i> Dashboard</a>
            <a href="user_mngt.php"><i class="fa fa-users"></i> User Management</a>
            <a href="adminview.php" class="active"><i class="fa fa-comment-dots"></i> Feedback Management</a>
            <a href="adminreport.php"><i class="fa fa-chart-line"></i> Reports & Analytics</a>
            <a href="office.php"><i class="fa fa-industry"></i> Offices</a>
            <a href="activity_log.php"><i class="fa fa-history"></i> Activity Log</a>
            <a href="training.php"><i class="fa fa-brain"></i> Model Training</a>
            <a href="settings.php"><i class="fa fa-gear"></i> Admin Settings</a>
            <a class="logout" role="button" id="btnLogout"><i class="fa fa-sign-out-alt"></i> Log out</a>
        </div>
        <div class="dashboard-content w-100">
            <nav class="navbar d-flex justify-content-between align-items-center">
                <button id="sidebarToggle" class="navbar-toggler" type="button" aria-label="Toggle sidebar" style="border:none;">
                    <i class="fa fa-bars fa-lg"></i>
                </button>
            </nav>
            <h2 class="mb-4" style="color:white;">Feedback Management</h2>
            <div class="table-responsive">
                <div class="feedback-table">
                    <table id="adminview_tbl" class="display">
                        <thead>
                            <tr>
                                <th>Office</th>
                                <th>Service</th>
                                <th>Feedback</th>
                                <th>Category</th>
                                <th>Date</th>
                                <th>Action</th>   
                            </tr>
                        </thead>
                        <tbody>
                        <!-- content here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/dataTables.min.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/adminview.js"></script>
</body>
</html>
