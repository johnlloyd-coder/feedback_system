<?php 
session_start();
require_once('includes/config.php');
$cn = new config();
$conn = $cn->connectDB();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="font/css/all.css">
    <link rel="stylesheet" href="css/home.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top w-100">
        <div class="container-fluid">
            <div class="brand-group d-flex flex-column justify-content-center text-lg-start text-center mx-lg-0 mx-auto">
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
                    <img src="images/sunn-nb.png" class="logo me-2">
                    <a class="navbar-brand fw-bold" style="font-size:30px;">STATE UNIVERSITY OF NORTHERN NEGROS</a>
                </div>
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
                    <img src="images/rad.png" class="rad-logo mt-2 me-2">
                    <a class="navbar-brand fw-bold" style="font-size:25px;">Research and Development Office</a>
                </div>
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
                    <a class="navbar-brand" style="margin-left:15px;">
                    <i class="fa fa-comments" style="margin-right:10px;"></i> Student's Feedback
                    </a>
                </div>
            </div>
            <nav class="navbar d-flex justify-content-between align-items-center">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"
                    style="border:none;">
                    <i class="fa fa-bars fa-lg" style="color:#043D06;"></i>
                </button>
            </nav>
            <div class="collapse navbar-collapse justify-content-end mt-2 mt-lg-0" id="navbarNav">
                <ul class="navbar-nav text-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="home.php"><i class="fa fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fa fa-institution"></i> Send Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="fa fa-sign-in-alt"></i> Log In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="dashboard-content">
        <div class="col-12 col-md-12">
            <div class="filters row d-flex row justify-content-center">
                <div class="col-12 col-md-4 mb-3">
                    <select class="form-select" name="category" id="category">
                        <option>All Feedback</option>
                    </select>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <select class="form-select" name="office" id="office">
                        <option value="" >Select Office</option>
                    </select>
                </div>
                <div class="col-12 col-md-4 mb-3">
                    <input type="date" id="date" class="form-control">
                </div>
            </div>
        </div>
        <div class="dashboard row">
            <?php
            $feedbacks = $cn->getFeedbacks();
            foreach ($feedbacks as $fb) {
            ?>
            <div class="col-12 col-md-4 d-flex justify-content-center">
                <div class="feedback-card" 
                    data-category="<?php echo strtolower($fb['category']); ?>"
                    data-office="<?php echo strtolower($cn->getOffice($fb)); ?>"
                    data-date="<?php echo date('Y-m-d', strtotime($fb['time'])); ?>">

                    <div class="header">
                        <div>
                            <h6><?php echo $cn->getClient($fb); ?></h6>
                            <div class="office"><?php echo $cn->getOffice($fb); ?></div>
                            <div class="campus"><?php echo $cn->getCampus($fb); ?></div>
                        </div>
                        <div class="emoji ms-auto">
                            <h3>
                                <?php if ($fb['category'] == "Positive") { ?>
                                    <i class="fa fa-smile" style="color:green;"></i>
                                <?php } elseif ($fb['category'] == "Negative") { ?>
                                    <i class="fa fa-frown" style="color:red;"></i>
                                <?php } else { ?>
                                    <i class="fa fa-meh" style="color:gray;"></i>
                                <?php } ?>
                            </h3>
                        </div>
                    </div>
                    <p><?php echo $cn->getSuggestions($fb); ?></p>
                    <div class="footer">
                        <div class="sentiment"><?php echo $cn->getSentiment($fb); ?></div>
                        <small class="text-muted"><?php echo $cn->getTime($fb); ?></small>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/home.js"></script>
</body>
</html>
