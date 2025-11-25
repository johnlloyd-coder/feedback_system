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
    <link rel="stylesheet" href="css/training.css">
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
            <a href="training.php" class="active"><i class="fa fa-brain"></i> Model Training</a>
            <a href="settings.php"><i class="fa fa-gear"></i> Admin Settings</a>
            <a class="logout" role="button" id="btnLogout"><i class="fa fa-sign-out-alt"></i> Log out</a>
        </div>
        <div class="dashboard-content w-100">
            <nav class="navbar d-flex justify-content-between align-items-center">
                <button id="sidebarToggle" class="navbar-toggler" type="button" aria-label="Toggle sidebar" style="border:none;">
                    <i class="fa fa-bars fa-lg"></i>
                </button>
            </nav>
            <h2 class="mb-4" style="color:white;">Model Training</h2>
            <div class="row">
                <div class="col-12 col-md-6">
                    <form method="POST" id="frmDataSet" class="modal-body p-4">
                        <div class="mb-4">
                            <label for="sentiment" class="mb-1">Sentiment Category:</label><br>
                            <select class="form-select" name="sentiment" id="sentiment" required>
                                <option value="" selected>Select Category</option>
                                <option value="Positive">Positive</option>
                                <option value="Negative">Negative</option>
                                <option value="Neutral">Neutral</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="ftext" class="mb-1">Feedback Text:</label><br>
                            <textarea class="form-control" id="ftext" name="ftext" style="height: 125px;" placeholder="Type here..." required></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary" id="btnSave">Save Feedback</button>
                        </div>
                    </form>
                </div>
                <div class="col-12 col-md-6">
                    <div class="card p-4 mt-4 mt-md-0">
                        <p>
                            Click "Start Server" to start node.js server in port 3000. </br>
                            Then click “Train Model” to update the AI sentiment analyzer using the latest feedback data.
                            <br><br>
                            This process will:
                        </p>
                        <ul>
                            <li>Fetch feedback records from the database</li>
                            <li>Clean and translate the text</li>
                            <li>Retrain the sentiment model (Positive / Neutral / Negative)</li>
                            <li>Save the new trained model</li>
                        </ul>
                        <div class="text-end mt-3">
                            <button type="button" class="btn btn-warning" id="btnServer">Start Server</button>
                            <button type="button" class="btn btn-success" id="btnTrain">Train Model</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/dataTables.min.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/training.js"></script>
</body>
</html>
