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
    <link rel="stylesheet" href="css/index.css">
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
                        <a class="nav-link" href="home.php"><i class="fa fa-home"></i> Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php"><i class="fa fa-institution"></i> Send Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php"><i class="fa fa-sign-in-alt"></i> Log In</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="dashboard-content">
        <div class="row mt-3">
            <?php
            $offices = $cn->getOffices();
            foreach ($offices as $office) {
            ?>
                <div class="col-12 col-md-4 d-flex justify-content-center">
                    <div class="internal text-center">
                        <?php if (isset($office['sub_name'])) { ?>
                            <h6><?php echo $office['display_name']; ?></h6>
                            <div class="offices mb-2"><?php echo $office['sub_name']; ?></div>
                        <?php } else { ?>
                            <div class="offices mb-2"><?php echo $office['display_name']; ?></div>
                        <?php } ?>

                       <?php if ($office['office_name'] !== "Offices") { ?>
                            <button class="pdf view-pdf-btn"
                                    data-office="<?php echo $office['office_id']; ?>"
                                    data-office_name="<?php echo htmlspecialchars($office['office_name']); ?>">
                                View Citizen's Charter <i class="fa fa-arrow-circle-down"></i>
                            </button>
                            <button class="services view-services-btn"
                                    data-office="<?php echo $office['office_id']; ?>"
                                    data-office_name="<?php echo htmlspecialchars($office['office_name']); ?>">
                                View Services <i class="fa fa-arrow-circle-down"></i>
                            </button>
                        <?php } ?></br>

                        <button class="form-btn" data-bs-toggle="modal" data-bs-target="#showFORM" data-office="<?php echo $office['office_name']; ?>" data-officeid="<?php echo $office['office_id']; ?>">
                            Client Satisfaction Measurement <i class="fa fa-arrow-circle-down"></i>
                        </button>
                        <button class="feedback-btn" data-bs-toggle="modal" data-bs-target="#showFeedback" data-office_name="<?php echo $office['office_name']; ?>" data-office="<?php echo $office['office_id']; ?>">
                            Student Feedback <i class="fa fa-arrow-circle-down"></i>
                        </button>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #F9BB23, #FCE425);">
                    <h5 class="modal-title fw-bold" style="color: #000;">
                    Citizen's Charter for <span id="pdfModalLabel" style="color: #043D06;"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light p-0">
                    <div class="pdf-container border-0">
                    <iframe
                        id="pdfViewer"
                        src=""
                        width="100%"
                        height="750px"
                        style="border:none; border-radius: 0 0 1rem 1rem; background-color: #f8f9fa;">
                    </iframe>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0">
                    <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #F9BB23, #FCE425);">
                    <h5 class="modal-title fw-bold" style="color: #000;">
                        Available Services for <span id="serviceModalLabel" style="color: #043D06;"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="services_tbl" class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th class="py-3">Service Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <!-- content here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-0">
                    <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="showFeedback" tabindex="-1" aria-labelledby="showFeedbackLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #F9BB23, #FCE425);">
                    <h5 class="modal-title fw-bold" style="color: #000;">
                    Submit Feedback to <span id="feedbackTitle" style="color: #043D06;"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form method="POST" id="frmFeedback">
                        <input type="hidden" id="fb_office_id" name="office_id">
                        <input type="hidden" id="fb_office_name" name="office_name">
                        <div class="mb-3">
                            <label for="fb_client_type" class="form-label fw-semibold">Client Type</label>
                            <select class="form-select" name="client_type" id="fb_client_type" required>
                                <option value="Student" selected>Student</option>
                            </select>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="fb_campus" class="form-label fw-semibold">Campus Location</label>
                                <select class="form-select" name="campus" id="fb_campus" required>
                                    <option value="">Select Campus</option>
                                    <option value="Main Campus">Main Campus</option>
                                    <option value="Old Sagay Campus">Old Sagay Campus</option>
                                    <option value="Escalante Campus">Escalante Campus</option>
                                    <option value="Lagaan Campus (Calatrava)">Lagaan Campus (Calatrava)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="fb_service" class="form-label fw-semibold">Service Availed</label>
                                <select class="form-select" name="service" id="fb_service" required>
                                    <option value="">Select Service</option>
                                </select>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="mb-3">
                            <label for="fb_suggestions" class="form-label fw-semibold">
                            Suggestions on how we can further improve our services
                            </label>
                            <textarea class="form-control" id="fb_suggestions" name="suggestions" rows="4" placeholder="Type here..." required></textarea>
                        </div>
                        <div class="mb-4 text-center">
                            <label class="form-label fw-semibold d-block mb-2">Rate Our Service</label>
                            <div class="star-rating" style="font-size: 1.8rem; color: #ffc107;">
                                <input type="radio" name="responses[STARS]" id="star5" value="5" required><label for="star5">&#9733;</label>
                                <input type="radio" name="responses[STARS]" id="star4" value="4"><label for="star4">&#9733;</label>
                                <input type="radio" name="responses[STARS]" id="star3" value="3"><label for="star3">&#9733;</label>
                                <input type="radio" name="responses[STARS]" id="star2" value="2"><label for="star2">&#9733;</label>
                                <input type="radio" name="responses[STARS]" id="star1" value="1"><label for="star1">&#9733;</label>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2 fw-semibold" id="btnFormSubmit">Submit Feedback</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="showFORM" tabindex="-1" aria-labelledby="showFormLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header text-white" style="background: linear-gradient(135deg, #F9BB23, #FCE425);">
                    <h5 class="modal-title fw-bold" style="color: #000;">
                        Submit Client Satisfaction to <span id="formTitle" style="color: #043D06;"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-black" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="title text-center p-4 border-bottom">
                    <img src="images/sunn.png" alt="Logo" width="100" class="mb-3">
                    <h3 class="fw-bold text-warning mb-0 text-uppercase">State University of Northern Negros</h3>
                    <h5 class="text-muted mb-1">Research and Development Office</h5>
                    <p class="small mb-1">SUNN Old Sagay Campus, Sagay City, Negros Occidental, Philippines 6122</p>
                    <h3 class="fw-bold"><span class="text-danger">HELP US TO</span> <span class="text-success">SERVE YOU BETTER!</span></h3>
                </div>
                <div class="form-body px-4 pb-4">
                    <div class="alert alert-success small border-4 shadow-sm">
                    This Client Satisfaction Measurement (CSM) tracks the customer experience of government offices. Your feedback on your 
                    <u>recently concluded transaction</u> will help this office provide better service. Personal information will remain confidential.
                </div>
                <form method="POST" id="frmForm" class="mt-3">
                    <input type="hidden" id="office_id" name="office_id">
                    <input type="hidden" id="office_name" name="office_name" value="">
                    <h5 class="fw-bold text-warning mt-4 mb-3 border-bottom pb-1">Client Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Client Type:</label>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="form-check">
                                    <input type="radio" id="citizen" name="client_type" value="Citizen" class="form-check-input" required>
                                    <label class="form-check-label" for="citizen">Citizen</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="business" name="client_type" value="Business" class="form-check-input">
                                    <label class="form-check-label" for="business">Business</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="gov" name="client_type" value="Government" class="form-check-input">
                                    <label class="form-check-label" for="gov">Government (Employee or another agency)</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="student" name="client_type" value="Student" class="form-check-input">
                                    <label class="form-check-label" for="student">Student</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Sex:</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input type="radio" id="male" name="sex" value="Male" class="form-check-input" required>
                                    <label class="form-check-label" for="male">Male</label>
                                </div>
                                <div class="form-check">
                                    <input type="radio" id="female" name="sex" value="Female" class="form-check-input" required>
                                    <label class="form-check-label" for="female">Female</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label for="age" class="form-label fw-semibold">Age:</label>
                            <input type="number" class="form-control" id="age" name="age" placeholder="Enter Age" required>
                        </div>
                    </div>
                    <h5 class="fw-bold text-warning mt-5 mb-3 border-bottom pb-1">Service Information</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="campus" class="form-label fw-semibold">Campus Location:</label>
                            <select class="form-select" name="campus" id="campus" required>
                                <option value="">Select Campus</option>
                                <option value="Main Campus">Main Campus</option>
                                <option value="Old Sagay Campus">Old Sagay Campus</option>
                                <option value="Escalante Campus">Escalante Campus</option>
                                <option value="Lagaan Campus (Calatrava)">Lagaan Campus (Calatrava)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="service" class="form-label fw-semibold">Service Availed:</label>
                            <select class="form-select" name="service" id="service" required>
                                <option value="">Select Service</option>
                            </select>
                        </div>
                    </div>
                    <h5 class="fw-bold text-warning mt-5 mb-3 border-bottom pb-1">Citizen’s Charter (CC)</h5>
                    <p class="small text-muted">Please answer the Citizen’s Charter (CC) questions below.</p>
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <label class="fw-semibold d-block mb-2">CC1: Which of the following best describes your awareness of a Citizen’s Charter (CC)?</label>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC1Q1" name="responses[CC1]" value="1" class="form-check-input" required>
                            <label class="form-check-label" for="CC1Q1">1. I know what a Citizen’s Charter (CC) is, and I saw it in the office.</label>
                        </div>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC1Q2" name="responses[CC1]" value="2" class="form-check-input">
                            <label class="form-check-label" for="CC1Q2">2. I know what a Citizen’s Charter (CC) is but I did NOT see it in the office.</label>
                        </div>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC1Q3" name="responses[CC1]" value="3" class="form-check-input">
                            <label class="form-check-label" for="CC1Q3">3. I learned of the Citizen’s Charter (CC) only when I saw it in the office.</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" id="CC1Q4" name="responses[CC1]" value="4" class="form-check-input">
                            <label class="form-check-label" for="CC1Q4">4. I do not know what a Citizen’s Charter (CC) is and I did not see one in this office.</label>
                        </div>
                    </div>
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <label class="fw-semibold d-block mb-2">CC2: If aware of Citizen’s Charter (CC) (answer 1-3 in CC1), would you say that the Citizen’s Charter of this office was …?</label>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC2Q1" name="responses[CC2]" value="1" class="form-check-input" required>
                            <label class="form-check-label" for="CC2Q1">1. Easy to see</label>
                        </div>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC2Q2" name="responses[CC2]" value="2" class="form-check-input">
                            <label class="form-check-label" for="CC2Q2">2. Somewhat easy to see</label>
                        </div>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC2Q3" name="responses[CC2]" value="3" class="form-check-input">
                            <label class="form-check-label" for="CC2Q3">3. Difficult to see</label>
                        </div>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC2Q4" name="responses[CC2]" value="4" class="form-check-input">
                            <label class="form-check-label" for="CC2Q4">4. Not visible at all</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" id="CC2Q5" name="responses[CC2]" value="5" class="form-check-input">
                            <label class="form-check-label" for="CC2Q5">5. Not Applicable (N/A)</label>
                        </div>
                    </div>
                    <div class="p-3 rounded-3 bg-light border mb-4">
                        <label class="fw-semibold d-block mb-2">CC3: If aware of Citizen’s Charter (CC) (answer 1-3 in CC1), how much did the Citizen’s Charter help you in your transaction?</label>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC3Q1" name="responses[CC3]" value="1" class="form-check-input" required>
                            <label class="form-check-label" for="CC3Q1">1. Helped very much</label>
                        </div>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC3Q2" name="responses[CC3]" value="2" class="form-check-input">
                            <label class="form-check-label" for="CC3Q2">2. Somewhat helped</label>
                        </div>
                        <div class="form-check mb-1">
                            <input type="radio" id="CC3Q3" name="responses[CC3]" value="3" class="form-check-input">
                            <label class="form-check-label" for="CC3Q3">3. Did not help</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" id="CC3Q4" name="responses[CC3]" value="4" class="form-check-input">
                            <label class="form-check-label" for="CC3Q4">4. Not Applicable (N/A)</label>
                        </div>
                    </div>
                    <h5 class="fw-bold text-warning mt-5 mb-3 border-bottom pb-1">Service Quality Dimensions (SQD)</h5>
                    <div class="text-end mb-2">
                        <input type="checkbox" id="checkAllAgree" class="form-check-input me-2">
                        <label for="checkAllAgree" class="form-check-label small">Select All “Agree”</label>
                    </div>
                    <div class="table-responsive shadow-sm">
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-warning">
                                <tr class="text-center align-top">
                                    <th></th>
                                    <th>😠<br>Strongly Disagree</th>
                                    <th>😞<br>Disagree</th>
                                    <th>😐<br>Neither Agree nor Disagree</th>
                                    <th>🙂<br>Agree</th>
                                    <th>😃<br>Strongly Agree</th>
                                    <th>❌<br>N/A</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                <tr>
                                    <td class="text-start">SQD0. I am satisfied with the service that I availed.</td>
                                    <td><input type="radio" name="responses[SQD0]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD0]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD0]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD0]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD0]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD0]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD1. I spent a reasonable amount of time for my transaction.</td>
                                    <td><input type="radio" name="responses[SQD1]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD1]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD1]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD1]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD1]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD1]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD2. The office followed the transaction’s requirements and steps based on the information provided.</td>
                                    <td><input type="radio" name="responses[SQD2]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD2]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD2]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD2]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD2]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD2]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD3. The steps (including payment) I needed to do for my transaction were easy and simple.</td>
                                    <td><input type="radio" name="responses[SQD3]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD3]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD3]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD3]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD3]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD3]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD4. I easily found information about my transaction from the office or its website.</td>
                                    <td><input type="radio" name="responses[SQD4]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD4]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD4]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD4]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD4]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD4]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD5. I paid a reasonable amount of fees for my transaction. (If service was free, mark the N/A column)</td>
                                    <td><input type="radio" name="responses[SQD5]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD5]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD5]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD5]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD5]" value="Strongly Agree"></td>
                                    <td><input type="radio" id="SQD5NA" name="responses[SQD5]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD6. I feel the office was fair to everyone, or “walang pinapaboran,” during my transaction.</td>
                                    <td><input type="radio" name="responses[SQD6]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD6]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD6]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD6]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD6]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD6]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD7. I was treated courteously by the staff, and (if asked for help) the staff was helpful.</td>
                                    <td><input type="radio" name="responses[SQD7]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD7]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD7]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD7]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD7]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD7]" value="NA"></td>
                                </tr>
                                <tr>
                                    <td class="text-start">SQD8. I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.</td>
                                    <td><input type="radio" name="responses[SQD8]" value="Strongly Disagree" required></td>
                                    <td><input type="radio" name="responses[SQD8]" value="Disagree"></td>
                                    <td><input type="radio" name="responses[SQD8]" value="Neither"></td>
                                    <td><input type="radio" name="responses[SQD8]" value="Agree"></td>
                                    <td><input type="radio" name="responses[SQD8]" value="Strongly Agree"></td>
                                    <td><input type="radio" name="responses[SQD8]" value="NA"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <h5 class="fw-bold text-warning mt-5 mb-3 border-bottom pb-1">Suggestions</h5>
                    <label class="form-label fw-semibold">Suggestions on how we can further improve our services:</label>
                    <textarea class="form-control shadow-sm" id="suggestions" name="suggestions" rows="3" placeholder="Type here..." required></textarea>
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold shadow-sm" id="btnFeedbackSubmit">
                        Submit Feedback
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/sweetalert2.js"></script>
    <script src="js/index.js"></script>
</body>
</html>