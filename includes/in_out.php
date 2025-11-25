<?php
session_start();
require_once('config.php');
$cn = new config();
$conn = $cn->connectDB();

if(isset($_POST['action']) && $_POST['action']=="loginAdmin") {
    try{
        $uname = $cn->clean('uname');
        $pass = $cn->clean('pass');

        $sql = "SELECT admin_id, role, username, password FROM admin_tbl WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $uname);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($pass, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['role'] = $row['role'];
                $_SESSION['uname'] = $row['username'];
                $_SESSION['admin_id'] = $row['admin_id'];

                $time = date("Y-m-d H:i:s");
                $stmt2 = $conn->prepare("INSERT INTO login_history_tbl (admin_id, username, role, login_time) VALUES (?, ?, ?, ?)");
                $stmt2->bind_param("isss", $row['admin_id'], $row['username'], $row['role'], $time);
                $stmt2->execute();
                $_SESSION['log_id'] = $stmt2->insert_id;

                $response = array("success" => true, "message" => "Access Granted!");
            } else {
                $response = array("success" => false, "message" => "Invalid credentials!");
            }
        } else {
            $response = array("success" => false, "message" => "Invalid credentials!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Login Failed!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
}
elseif(isset($_POST['action']) && $_POST['action']=="loginStaff") {
    try{
        $username = $cn->clean('username');
        $passwd = $cn->clean('passwd');

        $sql = "SELECT user_id, office, role, username, password FROM user_tbl WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if (password_verify($passwd, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['office'] = $row['office'];
                $_SESSION['user_id'] = $row['user_id'];

                $time = date("Y-m-d H:i:s");
                $stmt2 = $conn->prepare("INSERT INTO login_history_tbl (user_id, username, role, login_time) VALUES (?, ?, ?, ?)");
                $stmt2->bind_param("isss", $row['user_id'], $row['username'], $row['role'], $time);
                $stmt2->execute();
                $_SESSION['log_id'] = $stmt2->insert_id;

                $response = array("success" => true, "message" => "Access Granted!");
            } else {
                $response = array("success" => false, "message" => "Invalid credentials!");
            }
        } else {
            $response = array("success" => false, "message" => "Invalid credentials!");
        }
    }
    catch(Exception $e) {
        $response = array("success" => false, "message" => "Login Failed!");
    }
    finally {
        $conn->close();
    }

    header("Content-Type: application/json");
    echo json_encode($response);
}
?>
