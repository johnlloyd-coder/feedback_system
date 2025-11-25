<?php
session_start();
require_once('config.php');
$cn = new config();
$conn = $cn->connectDB();

if(isset($_POST['office_id']) && !isset($_POST['action'])) {
    $office_id = $_POST['office_id'];

    try {
        $services = $cn->getServices($office_id);

        header("Content-Type: application/json");
        echo json_encode($services);
    } catch (Exception $e) {
        echo json_encode([]);
    }
    exit;
}

if(!isset($_POST['action']) && !isset($_GET['action'])) {
    try {
        $data = $cn->getFilterData();
        echo json_encode([
            "success" => true,
            "categories" => $data['categories'],
            "offices" => $data['offices']
        ]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "Failed to load filter data."]);
    }
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="addFeedback") {
    try {
        $office_id = $cn->clean('office_id');
        $service_id = $cn->clean('service');
        $client_type = $cn->clean('client_type');
        $sex = $cn->clean('sex');
        $age = $cn->clean('age');
        $campus = $cn->clean('campus');
        $suggestions = $cn->clean('suggestions');

        $sql = "INSERT INTO feedback_tbl (office_id, service_id, client_type, sex, age, campus, suggestions) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iisssss', $office_id, $service_id, $client_type, $sex, $age, $campus, $suggestions);

        if($stmt->execute()) {
            $feedback_id = $conn->insert_id;

            if(isset($_POST['responses']) && is_array($_POST['responses'])) {
                $sql2 = "INSERT INTO response_tbl (feedback_id, question_code, answer) VALUES (?, ?, ?)";
                $stmt2 = $conn->prepare($sql2);

                foreach($_POST['responses'] as $question_code => $answer) {
                    $stmt2->bind_param('iss', $feedback_id, $question_code, $answer);
                    $stmt2->execute();
                }
                $stmt2->close();
            }

            exec("node sentiment_process.js 2>&1", $output, $return_var);

            $response = array("success" => true, "message" => "Feedback Submitted Successfully!");
        } else {
            $response = array("success" => false, "message" => "Failed to Save Feedback!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Failed to Save Feedback!");
    }
    finally {
        $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="addStudentFeedback") {
    try {
        $office_id = $cn->clean('office_id');
        $service_id = $cn->clean('service');
        $client_type = $cn->clean('client_type');
        $campus = $cn->clean('campus');
        $suggestions = $cn->clean('suggestions');

        $sql = "INSERT INTO feedback_tbl (office_id, service_id, client_type, campus, suggestions) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('iisss', $office_id, $service_id, $client_type, $campus, $suggestions);

        if($stmt->execute()) {
            $feedback_id = $conn->insert_id;

            if(isset($_POST['responses']) && is_array($_POST['responses'])) {
                $sql2 = "INSERT INTO response_tbl (feedback_id, question_code, answer) VALUES (?, ?, ?)";
                $stmt2 = $conn->prepare($sql2);

                foreach($_POST['responses'] as $question_code => $answer) {
                    $stmt2->bind_param('iss', $feedback_id, $question_code, $answer);
                    $stmt2->execute();
                }
                $stmt2->close();
            }

            exec("node sentiment_process.js 2>&1", $output, $return_var);

            $response = array("success" => true, "message" => "Feedback Submitted Successfully!");
        } else {
            $response = array("success" => false, "message" => "Failed to Save Feedback!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Failed to Save Feedback!");
    }
    finally {
        $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_GET['action']) && $_GET['action'] === 'getRoles') {
    $office_name = $_GET['office'] ?? '';
    $roles = $cn->getRolesByOffice($office_name);
    echo json_encode(['success' => true, 'roles' => $roles]);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="addUser") {
    try {
        $fname = ucwords(strtolower($cn->clean('fname')));
        $office = html_entity_decode($cn->clean('office'));
        $role = $cn->clean('role');
        $contact_no = $cn->clean('contactno');
        $uname = $cn->clean('uname');
        $pass = $cn->clean('pass');
        $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "INSERT INTO user_tbl (fullname, office, role, contact_no, username, password) values(?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssssss', $fname, $office, $role, $contact_no, $uname, $hashedPassword);

        if($stmt->execute()) {
            $response = array("success" => true, "message" => "User Has Been Saved!");
        }
        else {
            $response = array("success" => false, "message" => "Failed to Save User!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Failed to Save User!");
    }
    finally {
        $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="updUser") {
    try {
        $uid = $cn->clean('uid');
        $fname = ucwords(strtolower($cn->clean('fname')));
        $office = html_entity_decode($cn->clean('office'));
        $role = $cn->clean('role');
        $contact_no = $cn->clean('contactno');
        $uname = $cn->clean('uname');
        $pass = $cn->clean('pass');
        
        if (!empty($pass)) {
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "UPDATE user_tbl SET fullname = ?, office = ?, role = ?, contact_no = ?, username = ?, password = ? WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ssssssi', $fname, $office, $role, $contact_no, $uname, $hashedPassword, $uid);
        } else {
            $sql = "UPDATE user_tbl 
                    SET fullname = ?, office = ?, role = ?, contact_no = ?, username = ?
                    WHERE user_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sssssi', $fname, $office, $role, $contact_no, $uname, $uid);
        }
        if($stmt->execute()) {
            $response = array("success" => true, "message" => "Record Updated!");
        } else {
            $response = array("success" => false, "message" => "Failed to Update Record!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Failed to Update Record!");
    }
    finally {
        $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="getUser") {
    try{
        $sql = "SELECT user_id, fullname, office, role, contact_no, username, password FROM user_tbl";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $user = $result->fetch_all(MYSQLI_ASSOC);
            $response = array("success" => true, "data" =>$user);
        }
        else {
            $response = array("success" => false, "message" => "Not Record Found in the Database!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Unable to Get Record from Database!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="delUser") {
    try {
        $uid = $cn->clean('uid');

        $sql = "DELETE FROM user_tbl WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $uid);

        if($stmt->execute()) {
            $response = array("success" => true, "message" => "Record Deleted Successfully!");
        }
        else {
            $response = array("success" => false, "message" => "Unable to Delete Record from Database!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Unable to Delete Record from Database!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="getAdminView") {
    try {
        $sql = "SELECT o.office_name, sv.service_name as service, f.feedback_id, f.suggestions AS feedback_text, COALESCE(st.category, 'Pending') AS category, f.created_at AS display_date
                FROM feedback_tbl f LEFT JOIN office_tbl o ON f.office_id = o.office_id LEFT JOIN service_tbl sv ON f.service_id = sv.service_id LEFT JOIN sentiment_tbl st ON
                f.feedback_id = st.feedback_id ORDER BY display_date DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $response = array("success" => true, "data" => $data);
        } else {
            $response = array("success" => false, "message" => "No feedback found.");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Error retrieving feedback.");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="delFeedback") {
    try {
        $fid = $cn->clean('fid');

        $sql = "DELETE FROM feedback_tbl WHERE feedback_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $fid);

        if($stmt->execute()) {
            $response = array("success" => true, "message" => "Record Deleted Successfully!");
        }
        else {
            $response = array("success" => false, "message" => "Unable to Delete Record from Database!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Unable to Delete Record from Database!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
}

if(isset($_POST['action']) && $_POST['action']=="getSentimentForStaff") {
    try {
        $office = $_SESSION['office'];

        $sql = "SELECT sv.service_name as service, f.feedback_id, f.suggestions AS feedback_text, COALESCE(st.category, 'Pending') AS category, f.created_at AS display_date
                FROM feedback_tbl f LEFT JOIN service_tbl sv ON f.service_id = sv.service_id LEFT JOIN sentiment_tbl st ON f.feedback_id = st.feedback_id
                LEFT JOIN office_tbl o ON f.office_id = o.office_id WHERE o.office_name= ? ORDER BY display_date DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $office);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $response = array("success" => true, "data" => $data);
        } else {
            $response = array("success" => false, "message" => "No services found for your office.");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Error retrieving services.");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action'] === 'getSingleOffice') {
    try {
        $office = $cn->getSingleOffice();
        header("Content-Type: application/json");
        echo json_encode($office);
    } catch (Exception $e) {
        echo json_encode([]);
    }
    exit;
}

if(isset($_POST['action']) && $_POST['action'] == "addService") {
    try {

        if (!isset($_SESSION['office'])) {
            throw new Exception("Office not found in session.");
        }

        $officeData = $cn->getSingleOffice();

         if (!$officeData) {
            throw new Exception("Office not found in database.");
        }

        $office_id = $officeData['office_id'];
        $service_name = $cn->clean('service');
        $is_free = isset($_POST['is_free']) ? intval($_POST['is_free']) : 0;

        $sql = "INSERT INTO service_tbl (office_id, service_name, is_free) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isi", $office_id, $service_name, $is_free);

        if ($stmt->execute()) {
            $response = array("success" => true, "message" => "Service Added Successfully!");
        } else {
            $response = array("success" => false, "message" => "Failed to Add Service!");
        }
    } catch (Exception $e) {
        $response = array("success" => false, "message" => "Failed to Add Service!");
    } finally {
        if (isset($stmt)) $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="getServicesForStaff") {
    try {
        $office = $_SESSION['office'];

        $sql = "SELECT s.service_id, s.service_name AS service, s.is_free FROM service_tbl s
                LEFT JOIN office_tbl o ON s.office_id = o.office_id WHERE o.office_name= ? ORDER BY s.service_name ASC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $office);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $response = array("success" => true, "data" => $data);
        } else {
            $response = array("success" => false, "message" => "No services found for your office.");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Error retrieving services.");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action'] == "updService") {
    try {
        $sid = $cn->clean('sid');
        $service_name = html_entity_decode($cn->clean('service'));
        $is_free = isset($_POST['is_free']) ? intval($_POST['is_free']) : 0;

        if (empty($sid)) {
            throw new Exception("Service ID is required.");
        }

        $sql = "UPDATE service_tbl SET service_name = ?, is_free = ? WHERE service_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sii', $service_name, $is_free, $sid);

        if ($stmt->execute()) {
            $response = array("success" => true, "message" => "Service Updated Successfully!");
        } else {
            $response = array("success" => false, "message" => "Failed to Update Service!");
        }
    } 
    catch (Exception $e) {
        $response = array("success" => false, "message" =>  "Failed to Update Service!");
    } 
    finally {
        if (isset($stmt)) $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="delService") {
    try {
        $sid = $cn->clean('sid');

        $sql = "DELETE FROM service_tbl WHERE service_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $sid);

        if($stmt->execute()) {
            $response = array("success" => true, "message" => "Service Deleted Successfully!");
        }
        else {
            $response = array("success" => false, "message" => "Unable to Delete Service from Database!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Unable to Delete Service from Database!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action'] == "uploadPDF") {
    try {
        if (!isset($_SESSION['office'])) {
            throw new Exception("Office not found in session.");
        }

        $officeData = $cn->getSingleOffice();
        if (!$officeData) {
            throw new Exception("Office not found in database.");
        }

        $office_id = $officeData['office_id'];

        if (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("PDF file is required.");
        }

        $file = $_FILES['pdf_file'];
        $fileName = basename($file['name']);
        $uploadDir = __DIR__ . '/../uploads/';
        $relativePath = 'uploads/' . $fileName;
        $uploadPath = $uploadDir . $fileName;

        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if ($fileType !== 'pdf') {
            throw new Exception("Only PDF files are allowed.");
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception("Failed to move uploaded file.");
        }

        $sql = "UPDATE office_tbl SET pdf_file = ? WHERE office_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $relativePath, $office_id);

        if ($stmt->execute()) {
            $response = ["status" => "success", "message" => "PDF uploaded successfully!"];
        } else {
            $response = ["status" => "error", "message" => "Failed to update database."];
        }

    } catch (Exception $e) {
        $response = ["status" => "error", "message" => "Failed to update database."];
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action'] == "getUploadedPDF") {
    try {
        if (!isset($_SESSION['office'])) {
            throw new Exception("Office not found in session.");
        }

        $officeData = $cn->getSingleOffice();
        if (!$officeData) {
            throw new Exception("Office not found in database.");
        }

        $office_id = $officeData['office_id'];

        $sql = "SELECT pdf_file FROM office_tbl WHERE office_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $office_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while ($row = $result->fetch_assoc()) {
            if (!empty($row['pdf_file'])) {
                $fileName = basename($row['pdf_file']);
                $filePath = $row['pdf_file'];
                $data[] = [
                    "file_name" => $fileName,
                    "file_path" => $filePath
                ];
            }
        }

        $response = [
            "status" => "success",
            "data" => $data
        ];
    } catch (Exception $e) {
        $response = [
            "status" => "error",
            "message" => $e->getMessage()
        ];
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if($_POST['action'] === "getServicePDF") {
    $office_id = intval($_POST['office_id']);
    $stmt = $conn->prepare("SELECT pdf_file FROM office_tbl WHERE office_id = ?");
    $stmt->bind_param("i", $office_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        if (!empty($row['pdf_file'])) {
            $data[] = [
                'file_name' => basename($row['pdf_file']),
                'file_path' => $row['pdf_file']
            ];
        }
    }

    echo json_encode([
        "status" => "success",
        "data" => $data
    ]);
    exit;
}

if(isset($_POST['action']) && $_POST['action'] == 'getServicesByOffice') {
    try {
        $office_id = $cn->clean('office_id');

        $sql = "SELECT service_id, service_name FROM service_tbl WHERE office_id = ? ORDER BY service_name ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $office_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $services = $result->fetch_all(MYSQLI_ASSOC);
            $response = [
                "success" => true,
                "data" => $services
            ];
        } else {
            $response = [
                "success" => false,
                "message" => "No services found for this office."
            ];
        }
    } catch (Exception $e) {
        $response = [
            "success" => false,
            "message" => "Error retrieving services."
        ];
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="addOffice") {
    try {
        $office = html_entity_decode($cn->clean('off_name'));
        $display = html_entity_decode($cn->clean('dis_name'));
        $sub = html_entity_decode($cn->clean('sub_name'));

        $sql = "INSERT INTO office_tbl (office_name, display_name, sub_name) values(?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sss', $office, $display, $sub);

        if($stmt->execute()) {
            $response = array("success" => true, "message" => "New Office Has Been Saved!");
        }
        else {
            $response = array("success" => false, "message" => "Failed to Insert Office!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Failed to Insert Office!");
    }
    finally {
        $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="updOffice") {
    try {
        $oid = $cn->clean('oid');
        $office = html_entity_decode($cn->clean('off_name'));
        $display = html_entity_decode($cn->clean('dis_name'));
        $sub = html_entity_decode($cn->clean('sub_name'));

        
        $sql = "UPDATE office_tbl SET office_name = ?, display_name = ?, sub_name = ? WHERE office_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sssi', $office, $display, $sub, $oid);
        

        if($stmt->execute()) {
            $response = array("success" => true, "message" => "Office Updated!");
        } else {
            $response = array("success" => false, "message" => "Failed to Update Office!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Failed to Update Office!");
    }
    finally {
        $stmt->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="getOffices") {
    try{
        $sql = "SELECT office_id, office_name, display_name, sub_name FROM office_tbl";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $office = $result->fetch_all(MYSQLI_ASSOC);
            $response = array("success" => true, "data" =>$office);
        }
        else {
            $response = array("success" => false, "message" => "Not Office Found in the Database!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Unable to Get Office from Database!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if(isset($_POST['action']) && $_POST['action']=="delOffice") {
    try {
        $oid = $cn->clean('oid');

        $sql = "DELETE FROM office_tbl WHERE office_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $oid);

        if($stmt->execute()) {
            $response = array("success" => true, "message" => "Office Deleted Successfully!");
        }
        else {
            $response = array("success" => false, "message" => "Unable to Delete Office from Database!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Unable to Delete Office from Database!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == "getAdminInfo") {
    try {
        if (!isset($_SESSION['uname'])) {
            throw new Exception("No active session found.");
        }

        $username = $_SESSION['uname'];
        $stmt = $conn->prepare("SELECT * FROM admin_tbl WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            $response = ["success" => true, "data" => $admin];
        } else {
            $response = ["success" => false, "message" => "Admin not found."];
        }
    } catch (Exception $e) {
        $response = ["success" => false, "message" => "Error retrieving admin info."];
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == "updateAdminInfo") {
    try {
        $admin_id = $_POST['admin_id'];
        $fullname = trim($_POST['fullname']);
        $username = trim($_POST['username']);
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        $stmt = $conn->prepare("SELECT * FROM admin_tbl WHERE admin_id = ?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if (!$admin) {
            throw new Exception("Admin not found.");
        }

        if (!empty($old_password) || !empty($new_password) || !empty($confirm_password)) {
            if (!password_verify($old_password, $admin['password'])) {
                throw new Exception("Old password is incorrect.");
            }

            if ($new_password !== $confirm_password) {
                throw new Exception("New password do not match.");
            }

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE admin_tbl SET fullname = ?, username = ?, password = ? WHERE admin_id = ?");
            $stmt->bind_param("sssi", $fullname, $username, $hashed_password, $admin_id);
        } else {
            $stmt = $conn->prepare("UPDATE admin_tbl SET fullname = ?, username = ? WHERE admin_id = ?");
            $stmt->bind_param("ssi", $fullname, $username, $admin_id);
        }

        if ($stmt->execute()) {
            if ($_SESSION['uname'] !== $username) {
                $_SESSION['uname'] = $username;
            }

            $response = ["success" => true, "message" => "Admin info updated successfully."];
        } else {
            throw new Exception("Failed to update admin info.");
        }

    } catch (Exception $e) {
        $response = ["success" => false, "message" => $e->getMessage()];
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == "getUserInfo") {
    try {
        if (!isset($_SESSION['username'])) {
            throw new Exception("No active session found.");
        }

        $username = $_SESSION['username'];
        $stmt = $conn->prepare("SELECT * FROM user_tbl WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $response = ["success" => true, "data" => $user];
        } else {
            $response = ["success" => false, "message" => "User not found."];
        }
    } catch (Exception $e) {
        $response = ["success" => false, "message" => "Error retrieving user info."];
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] == "updateUserInfo") {
    try {
        $user_id = $_POST['user_id'];
        $fullname = trim($_POST['fullname']);
        $contact_no = trim($_POST['contact_no']);
        $username = trim($_POST['username']);
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        $stmt = $conn->prepare("SELECT * FROM user_tbl WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            throw new Exception("User not found.");
        }

        if (!empty($old_password) || !empty($new_password) || !empty($confirm_password)) {
            if (!password_verify($old_password, $user['password'])) {
                throw new Exception("Old password is incorrect.");
            }

            if ($new_password !== $confirm_password) {
                throw new Exception("New password do not match.");
            }

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE user_tbl SET fullname = ?, contact_no = ?, username = ?, password = ? WHERE user_id = ?");
            $stmt->bind_param("ssssi", $fullname, $contact_no, $username, $hashed_password, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE user_tbl SET fullname = ?, contact_no = ?, username = ? WHERE user_id = ?");
            $stmt->bind_param("sssi", $fullname, $contact_no, $username, $user_id);
        }

        if ($stmt->execute()) {
            if ($_SESSION['username'] !== $username) {
                $_SESSION['username'] = $username;
            }

            $response = ["success" => true, "message" => "User info updated successfully."];
        } else {
            throw new Exception("Failed to update user info.");
        }

    } catch (Exception $e) {
        $response = ["success" => false, "message" => $e->getMessage()];
    } finally {
        if (isset($stmt)) $stmt->close();
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
    exit;
}
?>