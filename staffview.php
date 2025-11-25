<?php
session_start();
require_once('includes/config.php');
$cn = new config();
$conn = $cn->connectDB();

if(isset($_SESSION['username'])=="") {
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
    <link rel="stylesheet" href="css/staffview.css">
</head>
<body>
    <div class="d-flex flex-column flex-md-row">
        <div class="sidebar text-center">
            <img src="images/sunn-nb.png" class="logo">
            <h4><?php echo $_SESSION['username'];?></h4>
            <h6><?php echo $_SESSION['role'];?></h6>
            <a href="staff.php"><i class="fa fa-dashboard"></i> Dashboard</a>
            <a href="staffview.php" class="active"><i class="fa fa-comment"></i> View Feedback</a>
            <a href="staffreport.php"><i class="fa fa-chart-line"></i> Reports & Analytics</a>
            <a href="service.php"><i class="fa fa-briefcase"></i> Services</a>
            <a href="stafftraining.php"><i class="fa fa-brain"></i> Model Training</a>
            <a href="usersettings.php"><i class="fa fa-gear"></i> Staff Settings</a>
            <a class="logout" role="button" id="btnLogout"><i class="fa fa-sign-out-alt"></i> Log out</a>
        </div>
        <div class="dashboard-content w-100">
            <nav class="navbar d-flex justify-content-between align-items-center">
                <button id="sidebarToggle" class="navbar-toggler" type="button" aria-label="Toggle sidebar" style="border:none;">
                    <i class="fa fa-bars fa-lg"></i>
                </button>
            </nav>
            <h2 class="mb-4" style="color:white;">View Feedback</h2>
            <div class="feedback-table table-responsive">
                <table id="staffsentiment_tbl" class="display">
                    <thead>
                        <tr>
                            <th>Service Availed</th>
                            <th>Feedback</th>
                            <th>Category</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                    <!-- content here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/dataTables.min.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/staffview.js"></script>
</body>
</html>
