<?php
session_start();
require_once('includes/config.php');
$cn = new config();
$conn = $cn->connectDB();

if(isset($_SESSION['username'])=="") {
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
  <link rel="stylesheet" href="css/staff.css">
</head>
<body>
  <div class="d-flex flex-column flex-md-row">
    <div class="sidebar text-center">
      <img src="images/sunn-nb.png" class="logo">
      <h4><?php echo $_SESSION['username'];?></h4>
      <h6><?php echo $_SESSION['role'];?></h6>
      <a href="staff.php" class="active"><i class="fa fa-dashboard"></i> Dashboard</a>
      <a href="staffview.php"><i class="fa fa-comment"></i> View Feedback</a>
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
      <h2 class="mb-4" style="color:white;">Dashboard</h2>
      <div class="col-12 col-md-4">
        <select id="serviceSelect" class="form-select">
          <option value="All Services" selected>All Services</option>
        </select>
      </div>
      <div class="row gm-1 mt-2">
        <div class="col-6 col-md-3 mt-2">
          <a href="staffview.php" class="text-decoration-none text-dark">
            <div class="card-sum">
              <h6>Total Feedback</h6>
              <div class="stat-number" id="totalCard">0</div>
              <div class="stat-change">Total feedback for <?php echo $monthName; ?></div>
            </div>
          </a>
        </div>
        <div class="col-6 col-md-3 mt-2">
          <div class="card-sum" onclick="highlightSection('positiveChartSection')" style="cursor: pointer;">
            <h6>Positive Sentiment</h6>
            <div class="stat-number" id="positiveCard">0%</div>
            <div class="stat-change">Total percent for <?php echo $monthName; ?></div>
          </div>
        </div>
        <div class="col-6 col-md-3 mt-2">
          <div class="card-sum" onclick="highlightSection('negativeChartSection')" style="cursor: pointer;">
            <h6>Negative Sentiment</h6>
            <div class="stat-number" id="negativeCard">0%</div>
            <div class="stat-change">Total percent for <?php echo $monthName; ?></div>
          </div>
        </div>
        <div class="col-6 col-md-3 mt-2">
          <div class="card-sum" onclick="highlightSection('neutralChartSection')" style="cursor: pointer;">
            <h6>Neutral Sentiment</h6>
            <div class="stat-number" id="neutralCard">0%</div>
            <div class="stat-change">Total percent for <?php echo $monthName; ?></div>
          </div>
        </div>
        <div class="col-12 col-md-4 mt-2">
          <div class="card card-summary p-3">
            <div class="text-black p-2 rounded">
              <h5 class="m-0 fw-bold">Awareness of a Citizen's Charter (CC)</h5>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myCC1Chart" height="300px" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4 mt-2">
          <div class="card card-summary p-3">
            <div class="text-black p-2 rounded">
              <h5 class="m-0 fw-bold">Visibility of Citizen's Charter (CC) in the Office</h5>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myCC2Chart" height="300px" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4 mt-2">
          <div class="card card-summary p-3">
            <div class="text-black p-2 rounded">
              <h5 class="m-0 fw-bold">Helpfulness of Citizen's Charter (CC)</h5>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myCC3Chart" height="300px" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4 mt-2">
          <div class="card card-summary p-3" style="height: 300px;">
            <div class="card-body scrollable-card">
              <h5 class="card-title">Service Quality Dimensions (SQD)</h5>
              <div id="serviceFeedbackContent">
                <ul id="serviceFeedbackContent">
                  <li><b>SQD0.</b> I am satisfied with the service that I availed.</li>
                  <li><b>SQD1.</b> I spent a reasonable amount of time for my transaction.</li>
                  <li><b>SQD2.</b> The office followed the transaction’s requirements and steps based on the information provided.</li>
                  <li><b>SQD3.</b> The steps (including payment) I needed to do for my transaction were easy and simple.</li>
                  <li><b>SQD4.</b> I easily found information about my transaction from the office or its website.</li>
                  <li><b>SQD5.</b> I paid a reasonable amount of fees for my transaction. (If service was free, mark the N/A column)</li>
                  <li><b>SQD6.</b> I feel the office was fair to everyone, or “walang pinapaboran,” during my transaction.</li>
                  <li><b>SQD7.</b> I was treated courteously by the staff, and (if asked for help) the staff was helpful.</li>
                  <li><b>SQD8.</b> I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-8 mt-2">
          <div class="card card-summary p-3">
            <div class="text-black p-2 rounded">
              <h5 class="m-0">Service Quality Dimensions (SQD) Responses</h5>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myServiceChart" height="200px" style="margin-top: 5px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4 mt-2" id="positiveChartSection">
          <div class="card card-summary p-3">
            <div class="result text-white p-2 text-center rounded">
              <h5 class="m-0">Positive Feedback</h5>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myPosChart" height="250px" style="margin-top: 20px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4 mt-2" id="negativeChartSection">
          <div class="card card-summary p-3">
            <div class="result text-white p-2 text-center rounded">
              <h5 class="m-0">Negative Feedback</h5>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myNegChart" height="250px" style="margin-top: 20px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-4 mt-2" id="neutralChartSection">
          <div class="card card-summary p-3">
            <div class="result text-white p-2 text-center rounded">
              <h5 class="m-0">Neutral Feedback</h5>
            </div>
            <div class="col-12 col-md-12 text-center">
              <canvas id="myNeutChart" height="250px" style="margin-top: 20px;"></canvas>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-12 mt-2">
          <div class="common-word-container">
            <h3>Common Word</h3>
            <div id="commonWords" class="tags"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="js/jquery-3.7.1.min.js"></script>
  <script src="js/sweetalert2.js"></script>
  <script src="js/chart.js"></script>
  <script src="js/staff.js"></script>

  <script>
    function highlightSection(sectionId) {
      const target = document.getElementById(sectionId);

      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'center' });

        target.classList.add('pop-effect');
        
        setTimeout(() => {
          target.classList.remove('pop-effect');
        }, 800);
      }
    }
  </script>

</body>
</html>
