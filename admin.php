<?php
session_start();
require_once('includes/config.php');
$cn = new config();
$conn = $cn->connectDB();

if(isset($_SESSION['uname'])=="") {
  header("Location:login.php");
  exit();
}

$monthName = date("F"); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Feedback System</title>
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <link rel="stylesheet" href="font/css/all.css">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body>
  <div class="d-flex flex-column flex-md-row">
    <div class="sidebar text-center">
      <img src="images/rad.png" class="logo">
      <h4><?php echo $_SESSION['role'];?></h4>
      <a href="admin.php" class="active"><i class="fa fa-dashboard"></i> Dashboard</a>
      <a href="user_mngt.php"><i class="fa fa-users"></i> User Management</a>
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
      <h2 class="mb-3" style="color:white;">Dashboard</h2>
      <div class="row gm-1">
        <div class="col-6 col-md-6">
          <a href="adminview.php" class="text-decoration-none text-dark">
            <div class="card-summary total-feedback">
              <h6>Total Feedback</h6>
              <div class="stat"><?php echo $cn->getFeedbackCount();?></div>
            </div>
          </a>
        </div>
        <div class="col-6 col-md-6">
          <a href="user_mngt.php" class="text-decoration-none text-dark">
            <div class="card-summary total-offices">
              <h6>Total Offices</h6>
              <div class="stat"><?php echo $cn->getOfficeCount();?></div>
            </div>
          </a>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <select id="officeSelect" class="form-select mb-3">
          <option value="All Offices" selected>All Offices</option>
        </select>
      </div>
      <div class="row gm-1">
        <div class="col-4 col-md-4">
          <div class="card-summary total-positive">
            <h6>Positive Sentiment</h6>
            <div class="stat-number" id="positiveCard">0%</div>
            <div class="stat-change">Total percent for <?php echo $monthName; ?></div>
          </div>
        </div>
        <div class="col-4 col-md-4">
          <div class="card-summary total-negative">
            <h6>Negative Sentiment</h6>
            <div class="stat-number" id="negativeCard">0%</div>
            <div class="stat-change">Total percent for <?php echo $monthName; ?></div>
          </div>
        </div>
        <div class="col-4 col-md-4">
          <div class="card-summary total-neutral">
            <h6>Neutral Sentiment</h6>
            <div class="stat-number" id="neutralCard">0%</div>
            <div class="stat-change">Total percent for <?php echo $monthName; ?></div>
          </div>
        </div>
      </div>
      <div class="row gm-1">
        <div class="col-12 col-md-4">
          <div class="card p-3 total-positive">
            <div class="text-black p-2 rounded">
              <div>
                <div class="card-title">Positive Ratings</div>
              </div>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myPositiveChart" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card p-3 total-negative">
            <div class="text-black p-2 rounded">
              <div>
                <div class="card-title">Negative Ratings</div>
              </div>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myNegativeChart" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card p-3 total-neutral">
            <div class="text-black p-2 rounded">
              <div>
                <div class="card-title">Neutral Ratings</div>
              </div>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myNeutralChart" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="row gm-1">
        <div class="col-12 col-md-8">
          <div class="card p-3">
            <div class="text-black p-2 rounded">
              <div>
                <div class="card-title">Total Average Ratings</div>
                <div class="small-muted">Average and breakdown by sentiment</div>
              </div>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myOfficeChart" height="220px" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4">
          <div class="card p-3">
            <div class="text-black p-2 rounded">
              <div>
                <div class="card-title">Monthly Average Ratings</div>
                <div class="small-muted">Average and breakdown by sentiment for <?php echo $monthName; ?></div>
              </div>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myMonthlyRatingsChart" height="200px" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="common-word-container">
            <h3>Common Word</h3>
            <div id="commonWords" class="tags"></div>
          </div>
        </div>
        <div class="col-12 col-md-6">
          <div class="office-container">
            <h3>Feedback on Offices</h3>
            <div class="small-muted">Breakdown by Office: Poor Service</div>
            <div id="qualityCheck"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="js/jquery-3.7.1.min.js"></script>
  <script src="js/sweetalert2.js"></script>
  <script src="js/chart.js"></script>
  <script src="js/admin.js"></script>
</body>
</html>
