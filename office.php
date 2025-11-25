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
    <link rel="stylesheet" href="css/office.css">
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
            <a href="office.php" class="active"><i class="fa fa-industry"></i> Offices</a>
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
            <h2 class="mb-4" style="color:white;">Offices</h2>
            <div class="feedback-table table-responsive">
                <div class="search-add">
                    <button class="btn btn-add" id="btnAdd"><I class="fa fa-plus"></i> Add Office</button>
                </div>
                <table id="office_tbl" class="display">
                    <thead>
                        <tr>
                            <th>Office Name</th>
                            <th>Display Name</th>
                            <th>Sub Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <!-- content here -->
                    </tbody>
                </table>
            </div>
        </div>
        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header mb-4">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Office</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div id="officePreview" class="internal text-center p-3 mb-3 border rounded shadow-sm" style="max-width:400px;margin:auto;background:white;">
                        <h6 id="previewDisplay" class="fw-semibold">Display Name Here</h6>
                        <div id="previewSub" class="fw-bold fs-4 mb-2 text-uppercase">Sub Name Here</div>
                        <div>
                            <a href="#" class="text-decoration-none me-3" style="color: #F9BB23;">
                                View Citizen's Charter <i class="fa fa-arrow-circle-down"></i>
                            </a>
                            <a href="#" class="text-decoration-none me-3" style="color: #F9BB23;">
                                View Services <i class="fa fa-arrow-circle-down"></i>
                            </a>
                            <a href="#" class="text-decoration-none me-3" style="color: #003C8F;">
                                Client Satisfaction Measurement <i class="fa fa-arrow-circle-down"></i>
                            </a></br>
                            <a href="#" class="text-decoration-none me-3" style="color: #043D06;">
                                Student Feedback <i class="fa fa-arrow-circle-down"></i>
                            </a>
                        </div>
                    </div>
                    <form method="POST" id="frmOffice">
                        <div class="modal-body">
                            <div class="mb-3">
                                <input type="hidden" name="oid" id="oid">
                                <label for="office">Office Name:</label><br>
                                <input type="text" class="form-control" placeholder="Enter Office Name" name="off_name" id="off_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="display">Display Name:</label><br>
                                <input type="text" class="form-control" placeholder="Enter Display Name" name="dis_name" id="dis_name">
                            </div>
                            <div class="mb-3">
                                <label for="sub">Sub Name:</label><br>
                                <input type="text" class="form-control" placeholder="Enter Sub Name" name="sub_name" id="sub_name">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSave">Add Office</button>
                            </div>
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
    <script src="js/office.js"></script>
</body>
</html>
