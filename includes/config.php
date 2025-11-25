<?php
class config {
    function connectDB() {
        require_once("conn.php");
        $db =  new mysqli(H, U, P, DB);
        
        return $db;
    }

    function clean($inputName) {
        $data = $_REQUEST[$inputName];
        $data = trim($data);
        $data = htmlspecialchars($data, ENT_QUOTES, "UTF-8");

        return $data;
    }

    function getOffices() {
        require_once("conn.php");
        $db =  new mysqli(H, U, P, DB);
        $sql = "SELECT * FROM office_tbl ORDER BY office_id";
        $result = $db->query($sql);

        $offices = [];
        while ($row = $result->fetch_assoc()) {
            $offices[] = [
                'office_id' => $row['office_id'],
                'office_name' => $row['office_name'],
                'display_name' => $row['display_name'] ?? $row['office_name'],
                'sub_name' => $row['sub_name'] ?? null
            ];
        }
        return $offices;
    }

    function getServices($office_id) {
        require_once("conn.php");
        $db = new mysqli(H, U, P, DB);

        $sql = "SELECT service_id, service_name, is_free FROM service_tbl WHERE office_id = ? ORDER BY service_name ASC";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("i", $office_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $services = [];
        while ($row = $result->fetch_assoc()) {
            $services[] = [
                'service_id' => $row['service_id'],
                'service_name' => $row['service_name'],
                'is_free' => (bool)$row['is_free']
            ];
        }

        $stmt->close();
        $db->close();
        return $services;
    }

    function getFilterData() {
        $db = $this->connectDB();

        $sql = "SELECT DISTINCT category FROM sentiment_tbl WHERE category IS NOT NULL ORDER BY category ASC";
        $result = $db->query($sql);

        $categories = [];
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row['category'];
        }

        $sql1 = "SELECT DISTINCT office_name FROM office_tbl WHERE office_name IS NOT NULL ORDER BY office_name ASC";
        $result1 = $db->query($sql1);

        $offices = [];
        while ($row = $result1->fetch_assoc()) {
            $offices[] = $row['office_name'];
        }

        $db->close();

        return [
            'categories' => $categories,
            'offices' => $offices
        ];
    }

    function getRolesByOffice($office_name) {
        $db = $this->connectDB();

        $sql = "SELECT DISTINCT r.role FROM role_tbl r INNER JOIN office_tbl o ON r.office_id = o.office_id WHERE o.office_name = ? AND r.role IS NOT NULL
                ORDER BY r.role ASC";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $office_name);
        $stmt->execute();
        $result = $stmt->get_result();

        $roles = [];
        while ($row = $result->fetch_assoc()) {
            $roles[] = $row['role'];
        }

        $stmt->close();
        $db->close();

        return $roles;
    }

    function getFeedbacks() {
        $db = $this->connectDB();

        $sql = "SELECT f.feedback_id, f.client_type, f.office_id, o.office_name, f.campus, f.suggestions, f.created_at AS time, s.category
                FROM feedback_tbl f LEFT JOIN office_tbl o ON f.office_id = o.office_id LEFT JOIN sentiment_tbl s ON f.feedback_id = s.feedback_id ORDER BY f.created_at DESC";
        $result = $db->query($sql);

        $feedbacks = [];
        while ($row = $result->fetch_assoc()) {
            $feedbacks[] = $row;
        }
        return $feedbacks;
    }

    function getClient($row) { return $row['client_type']; }
    function getOffice($row) { return $row['office_name']; }
    function getCampus($row) { return $row['campus']; }
    function getSuggestions($row) { return $row['suggestions']; }
    function getSentiment($row) { return $row['category']; }

    function getTime($row) {
        date_default_timezone_set('Asia/Manila');

        if (!isset($row['time'])) {
            return "no time data";
        }

        $timestamp = strtotime($row['time']);
        if ($timestamp === false) {
            return "invalid time";
        }

        $diff = time() - $timestamp;

        if ($diff < 60) {
            return "just now";
        } elseif ($diff < 3600) {
            return floor($diff / 60) . " minute(s) ago";
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . " hour(s) ago";
        } elseif ($diff < 604800) {
            return floor($diff / 86400) . " day(s) ago";
        } elseif ($diff < 2419200) {
            return floor($diff / 604800) . " week(s) ago";
        } else {
            return date("M d, Y", $timestamp);
        }
    }

    function getFeedbackCount($office = 'All Offices', $month = 'All Months') {
        require_once("conn.php");
        $db = new mysqli(H, U, P, DB);

        $sql = "SELECT COUNT(*) AS feedback_count FROM feedback_tbl f LEFT JOIN office_tbl o ON f.office_id = o.office_id WHERE 1=1";

        if ($office !== 'All Offices') {
            $sql .= " AND o.office_name = ?";
        }

        if ($month !== 'All Months') {
            $sql .= " AND MONTH(created_at) = ? AND YEAR(created_at) = YEAR(CURRENT_DATE())";
        }

        $stmt = $db->prepare($sql);

        if ($office !== 'All Offices' && $month !== 'All Months') {
            $stmt->bind_param('si', $office, $month);
        } elseif ($office !== 'All Offices' && $month === 'All Months') {
            $stmt->bind_param('s', $office);
        } elseif ($office === 'All Offices' && $month !== 'All Months') {
            $stmt->bind_param('i', $month);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $count = 0;
        if ($row = $result->fetch_assoc()) {
            $count = (int)$row['feedback_count'];
        }

        $stmt->close();
        $db->close();

        return $count;
    }
    
    function getOfficeCount() {
        require_once("conn.php");
        $db =  new mysqli(H, U, P, DB);
        $sql = "SELECT COUNT(DISTINCT office) AS office_count FROM user_tbl";
        $result = $db->query($sql);

        if ($result && $row = $result->fetch_assoc()) {
            return $row['office_count'];
        } else {
            return 0;
        }
    }

    function getTotalSentiment($category = null, $office = 'All Offices', $month = "All Months", $currentMonthOnly = false) {
        require_once("conn.php");
        $db = new mysqli(H, U, P, DB);

        $sql = "SELECT s.category, COUNT(*) AS count FROM sentiment_tbl s LEFT JOIN feedback_tbl f ON f.feedback_id = s.feedback_id 
                LEFT JOIN office_tbl o ON f.office_id = o.office_id WHERE 1=1";

        if ($currentMonthOnly) {
            $sql .= " AND MONTH(f.created_at) = MONTH(CURRENT_DATE()) 
                    AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
        } 

        elseif ($month !== "All Months") {
            $sql .= " AND MONTH(f.created_at) = $month AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
        } else {
            $sql .= " AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
        }

        if ($office !== 'All Offices') {
            $sql .= " AND o.office_name = ?";
        }

        $sql .= " GROUP BY s.category";

        $stmt = $db->prepare($sql);
        
        if ($office !== 'All Offices') {
            $stmt->bind_param('s', $office);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $counts = [
            'Positive' => 0,
            'Neutral'  => 0,
            'Negative' => 0
        ];
        $total = 0;
        
        while ($row = $result->fetch_assoc()) {
            $counts[$row['category']] = $row['count'];
            $total += $row['count'];
        }

        if ($total > 0) {
            foreach ($counts as $key => $val) {
                $counts[$key] = round(($val / $total) * 100, 2);
            }
        }
        if ($category !== null && isset($counts[$category])) {
            return $counts[$category];
        }

        return $counts;
    }

    function getCountPerService($service = 'All Services', $month = 'All Months', $currentMonthOnly = false) {
        require_once("conn.php");
        $db = new mysqli(H, U, P, DB);
        $office = $_SESSION['office'];

        $sql = "SELECT COUNT(*) AS total_count FROM feedback_tbl f INNER JOIN office_tbl o ON o.office_id = f.office_id 
                JOIN service_tbl s ON s.service_id = f.service_id WHERE o.office_name = ?";
                
        if ($currentMonthOnly) {
            $sql .= " AND MONTH(f.created_at) = MONTH(CURRENT_DATE()) 
                    AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
        } 
        
        elseif ($month !== 'All Months') {
            $sql .= " AND MONTH(f.created_at) = ? 
                    AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
        }

        if ($service !== 'All Services') {
            $sql .= " AND s.service_name = ?";
        }

        if ($month !== 'All Months' && !$currentMonthOnly && $service !== 'All Services') {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('sis', $office, $month, $service);
        } elseif ($month !== 'All Months' && !$currentMonthOnly && $service === 'All Services') {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('si', $office, $month);
        } elseif ($currentMonthOnly && $service !== 'All Services') {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('ss', $office, $service);
        } else {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('s', $office);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $count = 0;
        if ($result && $row = $result->fetch_assoc()) {
            $count = (int)$row['total_count'];
        }

        return $count;
    }

    function getStaffSentiment($category = null, $service= 'All Services', $month = 'All Months', $currentMonthOnly = false) {
        require_once("conn.php");
        $db = new mysqli(H, U, P, DB);
        $office = $_SESSION['office'];

        $sql = "SELECT st.category, COUNT(*) AS count FROM sentiment_tbl st LEFT JOIN feedback_tbl f ON f.feedback_id = st.feedback_id LEFT JOIN office_tbl o ON o.office_id = f.office_id
                LEFT JOIN service_tbl sv ON sv.service_id = f.service_id WHERE o.office_name = ?";
        
        if ($currentMonthOnly) {
            $sql .= " AND MONTH(f.created_at) = MONTH(CURRENT_DATE()) 
                    AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
        } 

        elseif ($month !== 'All Months') {
            $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
        }

        if ($service !== 'All Services') {
            $sql .= " AND sv.service_name = ?";
        }

        $sql .= " GROUP BY st.category";

        if ($month !== 'All Months' && !$currentMonthOnly && $service !== 'All Services') {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('sis', $office, $month, $service);
        } elseif ($month !== 'All Months' && !$currentMonthOnly && $service === 'All Services') {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('si', $office, $month);
        } elseif ($currentMonthOnly && $service !== 'All Services') {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('ss', $office, $service);
        } else {
            $stmt = $db->prepare($sql);
            $stmt->bind_param('s', $office);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $counts = [
            'Positive' => 0,
            'Neutral'  => 0,
            'Negative' => 0
        ];
        $total = 0;
        
        while ($row = $result->fetch_assoc()) {
            $counts[$row['category']] = $row['count'];
            $total += $row['count'];
        }

        if ($total > 0) {
            foreach ($counts as $key => $val) {
                $counts[$key] = round(($val / $total) * 100, 2);
            }
        }
        if ($category !== null && isset($counts[$category])) {
            return $counts[$category];
        }

        return $counts;
    }

    function getSingleOffice() {
        require_once("conn.php");
        $db = new mysqli(H, U, P, DB);

        if (!isset($_SESSION['office'])) {
            return null;
        }   
        
        $office_name= $_SESSION['office'];

        $sql = "SELECT office_id, office_name FROM office_tbl WHERE office_name = ?";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $office_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $office = $result->fetch_assoc();
        } else {
            $office = null;
        }

        $stmt->close();
        $db->close();
        return $office ;
    }
}
?>