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
    <link rel="stylesheet" href="css/service.css">
</head>
<body>
    <div class="d-flex flex-column flex-md-row">
        <div class="sidebar text-center">
            <img src="images/sunn-nb.png" class="logo">
            <h4><?php echo $_SESSION['username'];?></h4>
            <h6><?php echo $_SESSION['role'];?></h6>
            <a href="staff.php"><i class="fa fa-dashboard"></i> Dashboard</a>
            <a href="staffview.php"><i class="fa fa-comment"></i> View Feedback</a>
            <a href="staffreport.php"><i class="fa fa-chart-line"></i> Reports & Analytics</a>
            <a href="service.php" class="active"><i class="fa fa-briefcase"></i> Services</a>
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
            <h2 class="mb-4" style="color:white;">Services</h2>
            <div class="feedback-table table-responsive">
                <div class="search-add">
                    <button class="btn btn-add" id="btnAdd"><I class="fa fa-plus"></i> Add Service</button>
                </div>
                <table id="staffservices_tbl" class="display">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <!-- content here -->
                    </tbody>
                </table>
            </div>
            <h5 class="mt-4" style="color:white;">Citizen's Charter</h5>
            <div class="feedback-table table-responsive">
                <div class="search-add mb-2">
                    <button class="btn btn-add" id="btnUploadPDF"><i class="fa fa-upload"></i> Upload PDF</button>
                </div>
                <table id="CC_tbl" class="display">
                    <thead>
                        <tr>
                            <th>File Name</th>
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Service</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" id="frmService">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="office" class="form-label">Office</label>
                                <select class="form-select" name="office" id="office" disabled>
                                    <option value="">Loading...</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <input type="hidden" name="sid" id="sid">
                                <label for="service">Service Name:</label><br>
                                <input type="text" class="form-control" placeholder="Service Name" name="service" id="service" required>
                            </div>
                            <div class="mb-3">
                                <label for="is_free" class="form-label">Service Type</label>
                                <select class="form-select" name="is_free" id="is_free" required>
                                    <option value="" selected>Choose Service Type</option>
                                    <option value="1">Free</option>
                                    <option value="0">Paid</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary" id="btnSave">Add Service</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Upload Citizen's Charter PDF</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form id="frmUploadPDF" enctype="multipart/form-data">
                        <div class="modal-body">
                        <input type="hidden" id="office_id_pdf" name="office_id">
                        <div class="mb-3">
                            <label for="pdf_file" class="form-label">Select PDF file:</label>
                            <input type="file" class="form-control" name="pdf_file" id="pdf_file" accept="application/pdf" required>
                        </div>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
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
    <script src="js/service.js"></script>
</body>
</html>
