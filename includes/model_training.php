<?php
session_start();
require_once('config.php');
$cn = new config();
$conn = $cn->connectDB();

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'startServer') {
        $port = 3000;

        $connection = @fsockopen('localhost', $port);
        if (is_resource($connection)) {
            fclose($connection);
            echo json_encode(['success' => true, 'message' => 'Server already running.']);
            exit;
        }

        pclose(popen("start /B start_server.bat", "r"));

        $maxRetries = 10;
        $started = false;
        for ($i = 0; $i < $maxRetries; $i++) {
            sleep(1);
            $connection = @fsockopen('localhost', $port);
            if (is_resource($connection)) {
                fclose($connection);
                $started = true;
                break;
            }
        }

        if ($started) {
            echo json_encode(['success' => true, 'message' => 'Node.js server started successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to start Node.js server.']);
        }
        exit;
    }

    if ($action === 'startAndTrain') {
        $port = 3000;
        $connection = @fsockopen('localhost', $port);

        if (is_resource($connection)) {
            fclose($connection);
            echo json_encode(['started' => true]);
            exit;
        }

        exec("start start_server.bat");
        sleep(3);
        echo json_encode(['started' => true]);
        exit;
    }

    if ($action === "addDataSet") {
        try {
            $feedback_text = $cn->clean('ftext');
            $sentiment = $cn->clean('sentiment');

            $sql = "INSERT INTO dataset_tbl (feedback_text, sentiment) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ss', $feedback_text, $sentiment);

            if ($stmt->execute()) {
                $response = ["success" => true, "message" => "Feedback Text Saved!"];
            } else {
                $response = ["success" => false, "message" => "Failed to Save Feedback Text!"];
            }
        } catch (Exception $e) {
            $response = ["success" => false, "message" => "Failed to Save Feedback Text!"];
        } finally {
            $stmt->close();
        }

        header("Content-Type: application/json");
        echo json_encode($response);
        exit;
    }
}
