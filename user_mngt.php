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
    <link rel="stylesheet" href="css/user_mngt.css">
</head>
<body>
    <div class="d-flex flex-column flex-md-row">
        <div class="sidebar text-center">
            <img src="images/rad.png" class="logo">
            <h4><?php echo $_SESSION['role'];?></h4>
            <a href="admin.php"><i class="fa fa-dashboard"></i> Dashboard</a>
            <a href="user_mngt.php" class="active"><i class="fa fa-users"></i> User Management</a>
            <a href="adminview.php"><i class="fa fa-comment-dots"></i> Feedback Management</a>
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
            <h2 class="mb-4" style="color:white;">User Management</h2>
            <div class="feedback-table table-responsive">
                <div class="search-add">
                    <button class="btn btn-add" id="btnAdd"><I class="fa fa-plus"></i> Add User</button>
                </div>
                <table id="tbl_info" class="display">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Office</th>
                            <th>Role</th>
                            <th>Contact Number</th>
                            <th>Username</th>
                            <th>Password</th>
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
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add User</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" id="frmUser">
                        <div class="modal-body">
                            <div class="mb-2">
                                <input type="hidden" name="uid" id="uid">
                                <label for="fname">Full Name:</label><br>
                                <input type="text" class="form-control" placeholder="Full Name" name="fname" id="fname" required>
                            </div>
                            <div class="mb-2">
                                <label for="office">Office:</label><br>
                                <div class="form-fill">
                                    <select class="form-select" name="office" id="office" required>
                                        <option value="" selected>Select Office</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label for="role">Role:</label><br>
                                <div class="form-fill">
                                    <select class="form-select" name="role" id="role" required>
                                        <option value="" selected>Select Role</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label for="contactno">Contact Number:</label><br>
                                <input type="tel" class="form-control" placeholder="Contact No." name="contactno" id="contactno" required>
                            </div>
                            <div class="mb-2">
                                <label for="uname">Username:</label><br>
                                <input type="text" class="form-control" placeholder="Username" name="uname" id="uname" required>
                            </div>
                            <div class="mb-2">
                                <label for="pass">Password:</label><br>
                                <input type="password" class="form-control" placeholder="Password" name="pass" id="pass" required>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSave">Add User</button>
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
    <script src="js/user_mngt.js"></script>
</body>
</html>
