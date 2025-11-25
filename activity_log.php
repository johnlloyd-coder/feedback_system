<?php
session_start();
require_once('includes/config.php');
$cn = new config();
$conn = $cn->connectDB();

if(isset($_SESSION['uname'])=="") {
    header("Location:login.php");
    exit();
}

$result = $conn->query("SELECT username, role, login_time, logout_time FROM login_history_tbl ORDER BY login_time DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Feedback System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="font/css/all.css">
    <link rel="stylesheet" href="css/activity_log.css">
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
            <a href="activity_log.php" class="active"><i class="fa fa-history"></i> Activity Log</a>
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
            <h2 class="mb-4" style="color:white;">Activity Log</h2>
            <div class="table-responsive">
                <div class="feedback-table">
                    <table id="activity_tbl" class="display">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $row['username'] ?></td>
                                <td><?= $row['role'] ?></td>
                                <td><?= $row['login_time'] ?></td>
                                <td><?= $row['logout_time'] ?? '-' ?></td>
                            </tr>
                            <?php } ?>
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
    <script>
        $(document).ready(function() {
            loadTable();

            $(window).on('resize', function() {
                loadTable();
            });

            function loadTable() {
                if ($.fn.DataTable.isDataTable('#activity_tbl')) {
                    $('#activity_tbl').DataTable().destroy();
                }

                const enableScroll = $(window).width() <= 900;

                $('#activity_tbl').DataTable({
                    scrollX: enableScroll,
                    autoWidth: false,
                    responsive: !enableScroll,
                    "pageLength": 10,
                    "lengthMenu": [10],
                    order: [[2, "desc"]],
                    "language": {
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                        "infoEmpty": "No entries to show",
                        "lengthMenu": "_MENU_ entries per page"
                    }
                });
            }
        });
        
        $("#sidebarToggle").click(function () {
            $(".sidebar").toggleClass("show");
        });

        $(document).click(function (e) {
            if (!$(e.target).closest(".sidebar, #sidebarToggle").length) {
                $(".sidebar").removeClass("show");
            }
        });

        $(document).ready(function() {
            $("#btnLogout").click(function() {
                Swal.fire({
                    title: "Are you sure?",
                    text: "This will log you out!",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "logout.php";
                    }
                });
            });
        });
    </script>
</body>
</html>
