<?php
session_start();

if (!empty($_SESSION['uname'])) {
    header("Location: admin.php");
    exit();
} elseif (!empty($_SESSION['username'])) {
    header("Location: staff.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback System</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="font/css/all.css">
    <link rel="stylesheet" href="css/all.min.css" />
    <link rel="stylesheet" href="css/login.css" />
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
                <button class="navbar-toggler ms-aut" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation"
                    style="border:none;">
                    <i class="fa fa-bars fa-lg" style="color:#043D06;"></i>
                </button>
            </nav>
            <div class="collapse navbar-collapse justify-content-end mt-2 mt-lg-0" id="navbarNav">
                <ul class="navbar-nav text-center">
                    <li class="nav-item">
                        <a class="nav-link" href="home.php"><i class="fa fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fa fa-institution"></i> Send Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="login.php"><i class="fa fa-sign-in-alt"></i> Log In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-5" id="container">
        <div class="form-container sign-in-admin">
            <form id="adminLogin" method="POST">
                <h1>Admin</h1>
                <input type="text" id="uname"  name="uname" placeholder="Username" required>
                <input type="password" id="pass"  name="pass" placeholder="Password" required>
                <button>Sign In</button>
            </form>
        </div>
        <div class="form-container sign-in-staff">
            <form id="staffLogin" method="POST">
                <h1>Staff</h1>
                <input type="text" id="username"  name="username" placeholder="Username" required>
                <input type="password" id="passwd"  name="passwd" placeholder="Password" required>
                <button>Sign In</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Bright Morning, Admin!</h1>
                    <p>Enter your personal details to use all of site features</p>
                    <button class="hidden" id="login-staff">For Staff Click Here</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Bright Morning, Staff!</h1>
                    <p>Enter your personal details to use all of site features</p>
                    <button class="hidden" id="login-admin">For Admin Click Here</button>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/login.js"></script>
</body>
</html>
