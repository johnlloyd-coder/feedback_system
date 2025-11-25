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
    <link rel="stylesheet" href="css/staffreport.css">
</head>
<body>
    <div class="d-flex flex-column flex-md-row">
        <div class="sidebar text-center">
            <img src="images/sunn-nb.png" class="logo">
            <h4><?php echo $_SESSION['username'];?></h4>
            <h6><?php echo $_SESSION['role'];?></h6>
            <a href="staff.php"><i class="fa fa-dashboard"></i> Dashboard</a>
            <a href="staffview.php"><i class="fa fa-comment"></i> View Feedback</a>
            <a href="staffreport.php" class="active"><i class="fa fa-chart-line"></i> Reports & Analytics</a>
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
            <h2 class="mb-2" style="color:white;">Reports & Analytics</h2>
            <div class="gm-1">
                <div class="filters row d-flex flex-wrap justify-content-between align-items-center mt-3 mb-1">
                    <div class="col-12 col-md-4 mb-4">
                        <select id="serviceSelect" class="form-select">
                            <option value="All Services" selected>All Services</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 mb-4">
                        <select id="monthSelect" class="form-select">
                            <option value="All Months" selected>All Months</option>
                            <option value="1">January</option>
                            <option value="2">February</option>
                            <option value="3">March</option>
                            <option value="4">April</option>
                            <option value="5">May</option>
                            <option value="6">June</option>
                            <option value="7">July</option>
                            <option value="8">August</option>
                            <option value="9">September</option>
                            <option value="10">October</option>
                            <option value="11">November</option>
                            <option value="12">December</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 mb-4">
                        <button id="downloadPdf" class="btn" style="background-color:#FCE425;"><i class="fa fa-file-pdf"></i> Generate Report</button>
                    </div>
                </div>
                <div class="row" id="reportContent">
                    <div class="mb-2" style="color:#043D06;">
                        <h4><?php echo $_SESSION['office'];?></h4>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card mb-4">
                            <a href="staffview.php" class="text-decoration-none text-dark">
                                <div class="card-body d-flex align-items-center">
                                    <div>
                                        <h5 class="small-muted">Total Feedbacks</h5>
                                        <h2 class="card-text fw-bold" id="totalCard">0</h2>
                                    </div>
                                    <div class="ms-auto">
                                        <i class="fa fa-users" style="color:#003C8F;font-size:1.5rem;"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card mb-4">
                            <div class="card-body d-flex align-items-center">
                                <div>
                                    <h5 class="small-muted">Average Sentiment Ratings</h5>
                                    <h2 class="card-text fw-bold" id="avgSentiment">0</h2>
                                </div>
                                <div class="ms-auto">
                                    <i class="fa fa-chart-line" style="color:#FCE425;font-size:1.5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card mb-4">
                            <div class="card-body d-flex align-items-center">
                                <div>
                                    <h5 class="small-muted">Positive Sentiment</h5>
                                    <h2 class="card-text fw-bold" id="positiveCard">0%</h2>
                                </div>
                                <div class="ms-auto">
                                    <i class="fa fa-face-smile" style="color:green;font-size:1.5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12">
                        <div class="card p-3 mb-4">
                            <div class="text-black p-2 rounded">
                                <h5 class="m-0 fw-bold mb-2">Feedback Summary</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" style="border: 1px solid black;" id="tbl_info">
                                    <thead class="table-success" style="border: 1px solid black;">
                                        <tr>
                                            <th style="border:1px solid black;">Service</th>
                                            <th style="border:1px solid black;">Total Feedbacks</th>
                                            <th style="border:1px solid black;color:rgba(76, 175, 80, 0.7);">Positive</th>
                                            <th style="border:1px solid black;color:rgba(244, 67, 54, 0.7);">Negative</th>
                                            <th style="border:1px solid black;color:rgba(158, 158, 158, 0.7);;">Neutral</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Content Goes here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12">
                        <div class="card p-3 mb-4">
                            <div class="text-black p-2 rounded">
                                <h5 class="m-0 fw-bold">Feedback Trend Over Time</h5>
                            </div>
                            <div class="chart-section col-12 col-md-12 text-center">
                                <canvas id="myTrendChart" height="200px" style="margin-top: 5px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card p-3 mb-4">
                            <div class="text-black p-2 rounded">
                                <h5 class="m-0 fw-bold">Sentiment Distribution</h5>
                            </div>
                            <div class="chart-section col-12 col-md-12 text-center">
                                <canvas id="mySentimentChart" height="200px" style="margin-top: 5px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card p-3 mb-4">
                            <div class="text-black p-2 rounded">
                                <h5 class="m-0 fw-bold">Feedback by Client Type</h5>
                            </div>
                            <div class="chart-section col-12 col-md-12 text-center">
                                <canvas id="myClientTypeChart" height="200px" style="margin-top: 5px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12">
                        <div class="card p-3 mb-4">
                            <div class="text-black p-2 rounded">
                                <h5 class="m-0 fw-bold mb-2">Service Quality Dimensions (SQD) Responses</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" style="border: 1px solid black;" id="tbl_sqd_info">
                                    <thead class="table-success" style="border: 1px solid black;">
                                        <tr>
                                            <th style="border:1px solid black;">SQD</th>
                                            <th style="border:1px solid black;">Strongly Agree</th>
                                            <th style="border:1px solid black;">Agree</th>
                                            <th style="border:1px solid black;">Neither</th>
                                            <th style="border:1px solid black;">Disagree</th>
                                            <th style="border:1px solid black;">Strongly Disagree</th>
                                            <th style="border:1px solid black;">N/A</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Content Goes here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card p-3 mb-4">
                            <div class="text-black p-2 rounded">
                                <h5 class="m-0 fw-bold mb-2">Top Suggestions</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table" id="tbl_suggestions_info">
                                    <thead>
                                        <tr>
                                            <th>Service</th>
                                            <th>Suggestion</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Content Goes here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="card p-3 mb-4">
                            <div class="text-black p-2 rounded">
                                <h5 class="m-0 fw-bold mb-2">Most Reviewed Services</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table" id="tbl_rev_info">
                                    <tbody>
                                        <!-- Content Goes here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>  
        const loggedInUser = "<?php echo $_SESSION['username'] ?? 'Unknown User'; ?>";
    </script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/dataTables.min.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/chart.js"></script>
    <script src="js/jspdf.umd.min.js"></script>
    <script src="js/html2canvas.min.js"></script>
    <script src="js/staffreport.js"></script>
</html>