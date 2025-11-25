<?php
session_start();
require_once('config.php');
$cn = new config();
$conn = $cn->connectDB();

header('Content-Type: application/json');

if (isset($_POST['action']) && $_POST['action'] === 'getOffices') {
    $sql = "SELECT DISTINCT office_name FROM office_tbl ORDER BY office_name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $offices = [];
    while ($row = $result->fetch_assoc()) {
        $offices[] = $row['office_name'];
    }

    echo json_encode(['offices' => $offices]);
    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getTotalSentiment') {
    require_once('config.php');
    $cn = new config();
    $office = $_POST['office'] ?? 'All Offices';
    $month = $_POST['month'] ?? 'All Months';

    $currentMonthOnly = isset($_POST['currentMonthOnly']) ? filter_var($_POST['currentMonthOnly'], FILTER_VALIDATE_BOOLEAN) : false;

    $data = $cn->getTotalSentiment(null, $office, $month, $currentMonthOnly);

    echo json_encode($data);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAllPositive') {
    require_once('conn.php');
    $office = $_POST['office'] ?? 'All Offices';

    $sql = "SELECT DATE_FORMAT(s.time, '%Y-%m') AS month_year, COUNT(*) AS count FROM sentiment_tbl s INNER JOIN feedback_tbl f ON s.feedback_id = f.feedback_id
            INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE s.category = 'Positive' AND s.time >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')";

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= "
        GROUP BY YEAR(s.time), MONTH(s.time)
        ORDER BY YEAR(s.time) ASC, MONTH(s.time) ASC
    ";

    $stmt = $conn->prepare($sql);
    if ($office !== 'All Offices') $stmt->bind_param("s", $office);
    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $labels[] = date("F Y", strtotime($row['month_year'] . "-01"));
        $data[] = (int)$row['count'];
    }

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => ['rgba(76, 175, 80, 0.6)']
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAllNegative') {
    require_once('conn.php');
    $office = $_POST['office'] ?? 'All Offices';

    $sql = "SELECT DATE_FORMAT(s.time, '%Y-%m') AS month_year, COUNT(*) AS count FROM sentiment_tbl s INNER JOIN feedback_tbl f ON s.feedback_id = f.feedback_id
            INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE s.category = 'Negative' AND s.time >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')";

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= "
        GROUP BY YEAR(s.time), MONTH(s.time)
        ORDER BY YEAR(s.time) ASC, MONTH(s.time) ASC
    ";

    $stmt = $conn->prepare($sql);
    if ($office !== 'All Offices') $stmt->bind_param("s", $office);
    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $labels[] = date("F Y", strtotime($row['month_year'] . "-01"));
        $data[] = (int)$row['count'];
    }

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => ['rgba(244, 67, 54, 0.6)']
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAllNeutral') {
    require_once('conn.php');
    $office = $_POST['office'] ?? 'All Offices';

    $sql = "SELECT DATE_FORMAT(s.time, '%Y-%m') AS month_year, COUNT(*) AS count FROM sentiment_tbl s INNER JOIN feedback_tbl f ON s.feedback_id = f.feedback_id
            INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE s.category = 'Neutral'AND s.time >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')";

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= "
        GROUP BY YEAR(s.time), MONTH(s.time)
        ORDER BY YEAR(s.time) ASC, MONTH(s.time) ASC
    ";

    $stmt = $conn->prepare($sql);
    if ($office !== 'All Offices') $stmt->bind_param("s", $office);
    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $labels[] = date("F Y", strtotime($row['month_year'] . "-01"));
        $data[] = (int)$row['count'];
    }

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => ['rgba(158, 158, 158, 0.5)']
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getOfficeData') {
    $office = $_POST['office'] ?? 'All Offices';

    $sql = "SELECT SUM(CASE WHEN s.category = 'Positive' THEN 1 ELSE 0 END) AS positive_count, SUM(CASE WHEN s.category = 'Neutral' THEN 1 ELSE 0 END) AS neutral_count,
            SUM(CASE WHEN s.category = 'Negative' THEN 1 ELSE 0 END) AS negative_count FROM sentiment_tbl s INNER JOIN feedback_tbl f ON s.feedback_id = f.feedback_id
            INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE 1";

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $stmt = $conn->prepare($sql);

    if ($office !== 'All Offices') {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $row = $result->fetch_assoc();
    $data = [
        'Total' => [
            'Positive' => (int)$row['positive_count'],
            'Neutral'  => (int)$row['neutral_count'],
            'Negative' => (int)$row['negative_count']
        ]
    ];

    echo json_encode($data);
    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getMonthlyRatings') {
    $office = $_POST['office'] ?? 'All Offices';

    $sql = "SELECT DATE_FORMAT(f.created_at, '%Y-%m') AS month, SUM(CASE WHEN s.category = 'Positive' THEN 1 ELSE 0 END) AS positive_count,
            SUM(CASE WHEN s.category = 'Neutral' THEN 1 ELSE 0 END) AS neutral_count, SUM(CASE WHEN s.category = 'Negative' THEN 1 ELSE 0 END) AS negative_count
            FROM sentiment_tbl s INNER JOIN feedback_tbl f ON s.feedback_id = f.feedback_id INNER JOIN office_tbl o ON f.office_id = o.office_id 
            WHERE MONTH(f.created_at) = MONTH(CURRENT_DATE()) AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= " GROUP BY DATE_FORMAT(f.created_at, '%Y-%m')
              ORDER BY DATE_FORMAT(f.created_at, '%Y-%m') ASC";

    $stmt = $conn->prepare($sql);

    if ($office !== 'All Offices') {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $month = date("M Y", strtotime($row['month'] . "-01"));
        $data[$month] = [
            'Positive' => (int)$row['positive_count'],
            'Neutral'  => (int)$row['neutral_count'],
            'Negative' => (int)$row['negative_count']
        ];
    }

    echo json_encode($data);
    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAllCommonWords') {
    require_once('conn.php');
    $office = $_POST['office'] ?? 'All Offices';

    if ($office === 'All Offices') {
        $sql = "SELECT suggestions FROM feedback_tbl WHERE suggestions IS NOT NULL";
        $stmt = $conn->prepare($sql);
    } else {
        $sql = "SELECT suggestions FROM feedback_tbl f INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE suggestions IS NOT NULL AND o.office_name = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $text = "";
    while ($row = $result->fetch_assoc()) {
        $text .= " " . strtolower($row['suggestions']);
    }

    $words = str_word_count($text, 1);
    $wordCount = array_count_values($words);

    $stopwords = [
        'the','is','a','of','to','and','for','in','on','at','with','this','that','it','was','are','be','as','by','an','from','s',
        'or','but','if','so','then','because','about','into','over','after','before','too','very','also','can','could','should','would','will','just', 'within',
        'than','took','however','their','i','who','go','above',

        'ang','sa','ng','mga','si','kay','kina','ni','nina','kayo','kami','tayo','sila','ako','ikaw','siya','nila','nyo','namin','natin',
        'ko','mo','niya','ito','iyan','iyon','dito','diyan','doon','ganito','ganyan','ganun',
        'na','pa','nga','din','rin','man','lang','daw','raw','nang','may','wala','meron','yung','yong',
        'opo','po','ho','eh','ha','ay','ba','hindi','oo','para','pero','kahit','kung','kasi','pati','rin','lahat','iba','dahil','naman','tapos','muna','ulit',

        'ug','kita','kamo','mi','nato','ninyo','didto','adto','diri','karon','gani','lagi','ra','di','naa','kani','kana','kadto',
        'unsa','unsaon','kaayo','ka','maka','mao','pud','sad','bitaw','gyud','jud','unya','sige',
        'kag','subong','gid','ya','ara','ini','amo','imo','iya','kanimo','sang','abi','tani','kon','gidman'
    ];

    foreach ($stopwords as $stop) {
        unset($wordCount[$stop]);
    }

    arsort($wordCount);
    $topWords = array_slice(array_keys($wordCount), 0, 50);

    echo json_encode($topWords);
    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getServiceQuality') {
    require_once('conn.php');
    $office = $_POST['office'] ?? 'All Offices';

    $sql = "SELECT sv.service_name as service_name, COUNT(*) AS count FROM sentiment_tbl st INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN office_tbl o
            ON f.office_id = o.office_id INNER JOIN service_tbl sv ON f.service_id = sv.service_id WHERE st.category = 'Negative' AND st.time >= 
            DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), '%Y-%m-01')";

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= "
        GROUP BY sv.service_name
        ORDER BY count DESC
    ";

    $stmt = $conn->prepare($sql);
    if ($office !== 'All Offices') $stmt->bind_param("s", $office);
    $stmt->execute();
    $result = $stmt->get_result();

    $services = [];
    while ($row = $result->fetch_assoc()) {
        $services[] = [
            'service_name' => $row['service_name'] ?? 'Unknown Service',
            'count' => (int)$row['count']
        ];
    }

    echo json_encode(['services' => $services]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getFeedbackCount') {
    require_once('config.php');
    $cn = new config();
    $office = $_POST['office'] ?? 'All Offices';
    $month = $_POST['month'] ?? 'All Months';

    $count = $cn->getFeedbackCount($office, $month);

    echo json_encode(['total' => $count]);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAdminAverageMean') {
    $office = $_POST['office'] ?? 'All Offices';
    $month  = $_POST['month'] ?? 'All Months';

    $sql = "SELECT AVG(avg_mean) AS avg_mean FROM ( SELECT r.question_code, AVG( CASE WHEN r.question_code = 'STARS' THEN r.answer
            WHEN r.answer = 'Strongly Disagree' THEN 1 WHEN r.answer = 'Disagree' THEN 2 WHEN r.answer = 'Neither' THEN 3
            WHEN r.answer = 'Agree' THEN 4 WHEN r.answer = 'Strongly Agree' THEN 5 ELSE NULL END) AS avg_mean FROM response_tbl r
            INNER JOIN feedback_tbl f ON f.feedback_id = r.feedback_id INNER JOIN office_tbl o ON f.office_id = o.office_id 
            WHERE r.question_code IN ('SQD0','SQD1','SQD2','SQD3','SQD4','SQD5','SQD6','SQD7','SQD8','STARS')";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= " GROUP BY r.question_code ) AS subquery";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $avg_mean = 0;
    if ($row = $result->fetch_assoc()) {
        $avg_mean = (float)$row['avg_mean'];
    }

    echo json_encode(['avg_mean' => round($avg_mean, 2)]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAdminAverageSentiment') {
    $office = $_POST['office'] ?? 'All Offices';
    $month  = $_POST['month'] ?? 'All Months';

    $sql = "SELECT AVG(s.sentiment_score) AS avg_sentiment FROM sentiment_tbl s INNER JOIN feedback_tbl f ON s.feedback_id = f.feedback_id 
            INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE 1=1";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $avg_sentiment = 0;
    if ($row = $result->fetch_assoc()) {
        $avg_sentiment = (float)$row['avg_sentiment'];
    }

    echo json_encode(['avg_sentiment' => $avg_sentiment]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getOfficeRecords') {
    $office = $_POST['office'] ?? 'All Offices';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT sv.service_name AS service, COUNT(f.feedback_id) AS total_feedbacks, SUM(st.category = 'Positive') AS positive, SUM(st.category = 'Negative') AS negative,
            SUM(st.category = 'Neutral') AS neutral FROM sentiment_tbl st INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN service_tbl sv ON
            f.service_id = sv.service_id INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE 1=1";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    
    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= " GROUP BY sv.service_name ORDER BY sv.service_name ASC";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'service' => $row['service'],
            'total_feedbacks' => (int)$row['total_feedbacks'],
            'positive' => (int)$row['positive'],
            'negative' => (int)$row['negative'],
            'neutral' => (int)$row['neutral']
        ];
    }

    echo json_encode(['data' => $data]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getOfficeTrend') {
    $office = $_POST['office'] ?? '';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT DATE_FORMAT(f.created_at, '%Y-%m') AS month_year, COUNT(f.created_at) AS total_feedbacks
            FROM feedback_tbl f INNER JOIN office_tbl o on f.office_id = o.office_id WHERE 1=1";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= " GROUP BY YEAR(f.created_at), MONTH(f.created_at)
              ORDER BY YEAR(f.created_at), MONTH(f.created_at)";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $monthLabel = date("F Y", strtotime($row['month_year'] . "-01"));
        $labels[] = $monthLabel;
        $data[] = (int)$row['total_feedbacks'];
    }

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => 'rgba(33, 150, 243, 0.4)',
        'borderColor' => '#1976d2'
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getOfficeSentiment') {
    $office = $_POST['office'] ?? '';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT SUM(s.category = 'Positive') AS positive_count, SUM(s.category = 'Negative') AS negative_count, SUM(s.category = 'Neutral') AS neutral_count
            FROM sentiment_tbl s INNER JOIN feedback_tbl f ON s.feedback_id = f.feedback_id INNER JOIN office_tbl o ON f.office_id = o.office_id WHERE 1=1";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    
    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $stmt = $conn->prepare($sql);
    
    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    echo json_encode([
        'Positive' => (int)$data['positive_count'],
        'Negative' => (int)$data['negative_count'],
        'Neutral' => (int)$data['neutral_count']
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAllClientType') {
    $office = $_POST['office'] ?? '';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT f.client_type, COUNT(*) AS total FROM feedback_tbl f INNER JOIN office_tbl o ON o.office_id = f.office_id WHERE 1=1";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    if ($office !== 'All Offices') {
        $sql .= " AND p.office_name = ?";
    }

    $sql .= " GROUP BY f.client_type";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $clientTypes = [];
    $counts = [];

    while ($row = $result->fetch_assoc()) {
        $clientTypes[] = $row['client_type'];
        $counts[] = (int)$row['total'];
    }

    echo json_encode([
        'labels' => $clientTypes,
        'data' => $counts
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getOfficeSuggestions') {
    $office = $_POST['office'] ?? 'All Offices';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT sv.service_name as service, f.suggestions, f.created_at FROM feedback_tbl f INNER JOIN service_tbl sv ON sv.service_id = f.service_id
            INNER JOIN sentiment_tbl st ON st.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id WHERE f.suggestions IS NOT NULL 
            AND f.suggestions != '' AND st.category IN ('negative')";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    
    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= " ORDER BY sv.service_name ASC LIMIT 10";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $suggestions = [];
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = [
            'service_name'    => $row['service'],
            'suggestion_text' => $row['suggestions'],
            'created_at'  => $row['created_at']
        ];
    }

    echo json_encode(['suggestions' => $suggestions]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAllServiceReviews') {
    $office = $_POST['office'] ?? 'All Offices';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT s.service_name, COUNT(f.feedback_id) AS total_feedbacks FROM feedback_tbl f INNER JOIN service_tbl s ON s.service_id = f.service_id 
            INNER JOIN office_tbl o ON o.office_id = f.office_id WHERE 1=1";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(created_at) = YEAR(CURRENT_DATE())";
    }

    if ($office !== 'All Offices') {
        $sql .= " AND o.office_name = ?";
    }

    $sql .= " GROUP BY s.service_name ORDER BY total_feedbacks DESC LIMIT 10";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('is', $month, $office);
    } elseif ( $month === 'All Months' && $office !== 'All Offices') {
        $stmt->bind_param('s', $office);
    } elseif ($month !== 'All Months' && $office === 'All Offices') {
        $stmt->bind_param('i', $month);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $services = [];

    while ($row = $result->fetch_assoc()) {
        $services[] = [
            'service_name' => $row['service_name'],
            'total_feedbacks' => (int)$row['total_feedbacks']
        ];
    }

    echo json_encode(['services' => $services]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getServices') {
    $office = $_SESSION['office'];

    $sql = "SELECT DISTINCT s.service_name FROM service_tbl s INNER JOIN office_tbl o ON o.office_id = s.office_id  WHERE o.office_name = ? ORDER BY s.service_name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $office);
    $stmt->execute();
    $result = $stmt->get_result();

    $services = [];
    while ($row = $result->fetch_assoc()) {
        $services[] = $row['service_name'];
    }

    echo json_encode(['services' => $services]);
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getCountPerService') {
    require_once('config.php');
    $cn = new config();
    $service = $_POST['service'] ?? 'All Services';
    $month = $_POST['month'] ?? 'All Months';

    $currentMonthOnly = isset($_POST['currentMonthOnly']) ? filter_var($_POST['currentMonthOnly'], FILTER_VALIDATE_BOOLEAN) : false;
    
    $count = $cn->getCountPerService($service, $month, $currentMonthOnly);

    echo json_encode(['total' => $count]);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getStaffSentiment') {
    require_once('config.php');
    $cn = new config();
    $service = $_POST['service'] ?? 'All Services';
    $month = $_POST['month'] ?? 'All Months';

    $currentMonthOnly = isset($_POST['currentMonthOnly']) ? filter_var($_POST['currentMonthOnly'], FILTER_VALIDATE_BOOLEAN) : false;

    $data = $cn->getStaffSentiment(null, $service, $month, $currentMonthOnly);

    echo json_encode($data);
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getCC1') {
    $service = $_POST['service'] ?? '';
    $office = $_SESSION['office'];

    $sql = "SELECT SUM(CASE WHEN r.answer = '1' THEN 1 ELSE 0 END) AS opt1, SUM(CASE WHEN r.answer = '2' THEN 1 ELSE 0 END) AS opt2, SUM(CASE WHEN r.answer = '3' THEN 1 ELSE 0 END) AS opt3,
            SUM(CASE WHEN r.answer = '4' THEN 1 ELSE 0 END) AS opt4 FROM response_tbl r INNER JOIN feedback_tbl f ON r.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id
            INNER JOIN service_tbl s ON s.service_id = f.service_id WHERE o.office_name = ? AND r.question_code = 'CC1' AND MONTH(f.created_at) = MONTH(CURRENT_DATE()) AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";

    if ($service !== 'All Services') {
        $sql .= " AND s.service_name = ?";
    }

    $stmt = $conn->prepare($sql);

    if ($service !== 'All Services') {
        $stmt->bind_param("ss", $office, $service);
    } else {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    $data = [
        'CC1' => [
            'I know what a CC is and I saw this office’s CC' => (int)$result['opt1'],
            'I know what a CC is but did NOT see this office’s CC' => (int)$result['opt2'],
            'I learned of the CC only when I saw this office’s CC' => (int)$result['opt3'],
            'I do not know what a CC is and did not see one' => (int)$result['opt4']
        ]
    ];

    echo json_encode($data);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getCC2') {
    $service = $_POST['service'] ?? '';
    $office = $_SESSION['office'];

    $sql = "SELECT SUM(CASE WHEN r.answer = '1' THEN 1 ELSE 0 END) AS opt1, SUM(CASE WHEN r.answer = '2' THEN 1 ELSE 0 END) AS opt2, SUM(CASE WHEN r.answer = '3' THEN 1 ELSE 0 END) AS opt3,
            SUM(CASE WHEN r.answer = '4' THEN 1 ELSE 0 END) AS opt4, SUM(CASE WHEN r.answer = '5' THEN 1 ELSE 0 END) AS opt5 FROM response_tbl r INNER JOIN feedback_tbl f ON r.feedback_id = f.feedback_id
            INNER JOIN office_tbl o ON o.office_id = f.office_id INNER JOIN service_tbl s ON s.service_id = f.service_id WHERE o.office_name = ? AND r.question_code = 'CC2' AND MONTH(f.created_at) = MONTH(CURRENT_DATE()) AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";

    if ($service !== 'All Services') {
        $sql .= " AND s.service_name = ?";
    }

    $stmt = $conn->prepare($sql);

    if ($service !== 'All Services') {
        $stmt->bind_param("ss", $office, $service);
    } else {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    $data = [
        'CC2' => [
            'Easy to see' => (int)$result['opt1'],
            'Somewhat easy to see' => (int)$result['opt2'],
            'Difficult to see' => (int)$result['opt3'],
            'Not visible at all' => (int)$result['opt4'],
            'N/A' => (int)$result['opt5']
        ]
    ];

    echo json_encode($data);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getCC3') {
    $service = $_POST['service'] ?? '';
    $office = $_SESSION['office'];

    $sql = "SELECT SUM(CASE WHEN r.answer = '1' THEN 1 ELSE 0 END) AS opt1, SUM(CASE WHEN r.answer = '2' THEN 1 ELSE 0 END) AS opt2, SUM(CASE WHEN r.answer = '3' THEN 1 ELSE 0 END) AS opt3,
            SUM(CASE WHEN r.answer = '4' THEN 1 ELSE 0 END) AS opt4 FROM response_tbl r INNER JOIN feedback_tbl f ON r.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id
            INNER JOIN service_tbl s ON s.service_id = f.service_id WHERE o.office_name = ? AND r.question_code = 'CC3' AND MONTH(f.created_at) = MONTH(CURRENT_DATE()) AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";

    if ($service !== 'All Services') {
        $sql .= " AND s.service_name = ?";
    }

    $stmt = $conn->prepare($sql);

    if ($service !== 'All Services') {
        $stmt->bind_param("ss", $office, $service);
    } else {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    $data = [
        'CC3' => [
            'Helped very much' => (int)$result['opt1'],
            'Somewhat helped' => (int)$result['opt2'],
            'Did not help' => (int)$result['opt3'],
            'N/A' => (int)$result['opt4']
        ]
    ];

    echo json_encode($data);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getSQDResponses') {
    $office = $_SESSION['office'];
    $service = $_POST['service'] ?? '';
    $month = $_POST['month'] ?? 'All Months';
    $currentMonthOnly = isset($_POST['currentMonthOnly']) ? filter_var($_POST['currentMonthOnly'], FILTER_VALIDATE_BOOLEAN) : false;

    $sql = "SELECT r.question_code, SUM(CASE WHEN r.answer = 'Strongly Agree' THEN 1 ELSE 0 END) AS opt1, SUM(CASE WHEN r.answer = 'Agree' THEN 1 ELSE 0 END) AS opt2,
            SUM(CASE WHEN r.answer = 'Neither' THEN 1 ELSE 0 END) AS opt3, SUM(CASE WHEN r.answer = 'Disagree' THEN 1 ELSE 0 END) AS opt4,
            SUM(CASE WHEN r.answer = 'Strongly Disagree' THEN 1 ELSE 0 END) AS opt5, SUM(CASE WHEN r.answer = 'NA' THEN 1 ELSE 0 END) AS opt6 FROM response_tbl r
            INNER JOIN feedback_tbl f ON r.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id INNER JOIN service_tbl s
            ON s.service_id = f.service_id WHERE o.office_name = ?";

    if ($currentMonthOnly) {
        $sql .= " AND MONTH(f.created_at) = MONTH(CURRENT_DATE()) 
                  AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    } 

    elseif ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    else {
        $sql .= " AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    if ($service !== 'All Services') {
        $sql .= " AND s.service_name = ?";
    }

    $sql .= " AND r.question_code BETWEEN 'SQD0' AND 'SQD8'
            GROUP BY r.question_code
            ORDER BY r.question_code ASC";
    
    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && !$currentMonthOnly && $service !== 'All Services') {
        $stmt->bind_param('sis', $office, $month, $service);
    } elseif ($month !== 'All Months' && !$currentMonthOnly && $service === 'All Services') {
        $stmt->bind_param('si', $office, $month);
    } elseif ($currentMonthOnly && $service !== 'All Services') {
        $stmt->bind_param('ss', $office, $service);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[$row['question_code']] = [
            'Strongly Agree' => (int)$row['opt1'],
            'Agree' => (int)$row['opt2'],
            'Neither' => (int)$row['opt3'],
            'Disagree' => (int)$row['opt4'],
            'Strongly Disagree' => (int)$row['opt5'],
            'NA' => (int)$row['opt6']
        ];
    }

    echo json_encode($data);
    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getPositive') {
    $service = $_POST['service'] ?? '';
    $office = $_SESSION['office'];

    $sql = "SELECT DATE_FORMAT(st.time, '%Y-%m') AS month_year, COUNT(*) AS total_feedbacks, SUM(st.category = 'Positive') AS positive_count
            FROM sentiment_tbl st INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id
            INNER JOIN service_tbl sv ON sv.service_id = f.service_id WHERE o.office_name = ?";

    if ($service !== 'All Services') {
        $sql .= " AND sv.service_name = ?";
    }

    $sql .= " GROUP BY YEAR(st.time), MONTH(st.time)
              ORDER BY YEAR(st.time) DESC, MONTH(st.time) DESC
              LIMIT 3";

    $stmt = $conn->prepare($sql);

    if ($service !== 'All Services') {
        $stmt->bind_param("ss", $office, $service);
    } else {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $monthLabel = date("F Y", strtotime($row['month_year'] . "-01"));
        $labels[] = $monthLabel;
        $data[] = (int)$row['positive_count'];
    }

    $labels = array_reverse($labels);
    $data = array_reverse($data);

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => array_fill(0, count($labels), 'rgba(76, 175, 80, 0.6)')
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getNegative') {
    $service = $_POST['service'] ?? '';
    $office = $_SESSION['office'];

    $sql = "SELECT DATE_FORMAT(st.time, '%Y-%m') AS month_year, COUNT(*) AS total_feedbacks, SUM(st.category = 'Negative') AS negative_count
            FROM sentiment_tbl st INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id
            INNER JOIN service_tbl sv ON sv.service_id = f.service_id WHERE o.office_name = ?";

    if ($service !== 'All Services') {
        $sql .= " AND sv.service_name = ?";
    }

    $sql .= " GROUP BY YEAR(st.time), MONTH(st.time)
              ORDER BY YEAR(st.time) DESC, MONTH(st.time) DESC
              LIMIT 3";

    $stmt = $conn->prepare($sql);

    if ($service !== 'All Services') {
        $stmt->bind_param("ss", $office, $service);
    } else {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $monthLabel = date("F Y", strtotime($row['month_year'] . "-01"));
        $labels[] = $monthLabel;
        $data[] = (int)$row['negative_count'];
    }

    $labels = array_reverse($labels);
    $data = array_reverse($data);

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => array_fill(0, count($labels), 'rgba(244, 67, 54, 0.6)')
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getNeutral') {
    $service = $_POST['service'] ?? '';
    $office = $_SESSION['office'];

    $sql = "SELECT DATE_FORMAT(st.time, '%Y-%m') AS month_year, COUNT(*) AS total_feedbacks, SUM(st.category = 'Neutral') AS neutral_count
            FROM sentiment_tbl st INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id
            INNER JOIN service_tbl sv ON sv.service_id = f.service_id WHERE o.office_name = ?";

    if ($service !== 'All Services') {
        $sql .= " AND sv.service_name = ?";
    }

    $sql .= " GROUP BY YEAR(st.time), MONTH(st.time)
              ORDER BY YEAR(st.time) DESC, MONTH(st.time) DESC
              LIMIT 3";

    $stmt = $conn->prepare($sql);

    if ($service !== 'All Services') {
        $stmt->bind_param("ss", $office, $service);
    } else {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $monthLabel = date("F Y", strtotime($row['month_year'] . "-01"));
        $labels[] = $monthLabel;
        $data[] = (int)$row['neutral_count'];
    }

    $labels = array_reverse($labels);
    $data = array_reverse($data);

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => array_fill(0, count($labels), 'rgba(158, 158, 158, 0.5)')
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getCommonWords') {
    $service = $_POST['service'] ?? '';
    $office = $_SESSION['office'];

    $sql = "SELECT f.suggestions FROM feedback_tbl f INNER JOIN office_tbl o ON o.office_id = f.office_id INNER JOIN service_tbl s
            ON s.service_id = f.service_id WHERE f.suggestions IS NOT NULL AND o.office_name = ?";

    if ($service !== 'All Services') {
        $sql .= " AND s.service_name = ?";
    }

    $stmt = $conn->prepare($sql);

    if ($service !== 'All Services') {
        $stmt->bind_param("ss", $office, $service);
    } else {
        $stmt->bind_param("s", $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $text = "";
    while ($row = $result->fetch_assoc()) {
        $text .= " " . strtolower($row['suggestions']);
    }

    $words = str_word_count($text, 1);
    $wordCount = array_count_values($words);

    $stopwords = [
        'the','is','a','of','to','and','for','in','on','at','with','this','that','it','was','are','be','as','by','an','from','s',
        'or','but','if','so','then','because','about','into','over','after','before','too','very','also','can','could','should','would','will','just','within',
        'than','took','however','their','i','who','go','above',

        'ang','sa','ng','mga','si','kay','kina','ni','nina','kayo','kami','tayo','sila','ako','ikaw','siya','nila','nyo','namin','natin',
        'ko','mo','niya','ito','iyan','iyon','dito','diyan','doon','ganito','ganyan','ganun',
        'na','pa','nga','din','rin','man','lang','daw','raw','nang','may','wala','meron','yung','yong',
        'opo','po','ho','eh','ha','ay','ba','hindi','oo','para','pero','kahit','kung','kasi','pati','rin','lahat','iba','dahil','naman','tapos','muna','ulit',

        'ug','kita','kamo','mi','nato','ninyo','didto','adto','diri','karon','gani','lagi','ra','di','naa','kani','kana','kadto',
        'unsa','unsaon','kaayo','ka','maka','mao','pud','sad','bitaw','gyud','jud','unya','sige',

        'kag','subong','gid','ya','ara','ini','amo','imo','iya','kanimo','sang','abi','tani','kon','gidman'
    ];

    foreach ($stopwords as $stop) {
        unset($wordCount[$stop]);
    }

    arsort($wordCount);
    $topWords = array_slice(array_keys($wordCount), 0, 20);

    echo json_encode($topWords);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getAverageSentiment') {
    $office = $_SESSION['office'];
    $service = $_POST['service'] ?? 'All Services';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT AVG(st.sentiment_score) AS avg_sentiment FROM sentiment_tbl st INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN office_tbl o
            ON o.office_id = f.office_id INNER JOIN service_tbl sv ON sv.service_id = f.service_id WHERE o.office_name = ?";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    
    if ($service !== 'All Services') {
        $sql .= " AND sv.service_name = ?";
    }

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('sis', $office, $month, $service);
    } elseif ($month !== 'All Months' && $service === 'All Services') {
        $stmt->bind_param('si', $office, $month);
    } elseif ($month === 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('ss', $office, $service);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $avg_sentiment = 0;
    if ($row = $result->fetch_assoc()) {
        $avg_sentiment = (float)$row['avg_sentiment'];
    }

    echo json_encode(['avg_sentiment' => $avg_sentiment]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getServiceRecords') {
    $office = $_SESSION['office'];
    $service = $_POST['service'] ?? 'All Services';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT sv.service_name AS service, COUNT(f.feedback_id) AS total_feedbacks, SUM(st.category = 'Positive') AS positive, SUM(st.category = 'Negative') AS negative, SUM(st.category = 'Neutral') AS neutral FROM sentiment_tbl st
            INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN service_tbl sv ON sv.service_id = f.service_id INNER JOIN office_tbl o ON o.office_id = f.office_id WHERE o.office_name = ?";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    
    if ($service !== 'All Services') {
        $sql .= " AND sv.service_name = ?";
    }

    $sql .= " GROUP BY sv.service_name ORDER BY sv.service_name ASC";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('sis', $office, $month, $service);
    } elseif ($month !== 'All Months' && $service === 'All Services') {
        $stmt->bind_param('si', $office, $month);
    } elseif ($month === 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('ss', $office, $service);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $data = [];

    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'service' => $row['service'],
            'total_feedbacks' => (int)$row['total_feedbacks'],
            'positive' => (int)$row['positive'],
            'negative' => (int)$row['negative'],
            'neutral' => (int)$row['neutral']
        ];
    }

    echo json_encode(['data' => $data]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getTrend') {
    $office = $_SESSION['office'];
    $service = $_POST['service'] ?? '';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT DATE_FORMAT(f.created_at, '%Y-%m') AS month_year, COUNT(f.feedback_id) AS total_feedbacks
            FROM feedback_tbl f INNER JOIN office_tbl o ON o.office_id = f.office_id INNER JOIN service_tbl s
            ON s.service_id = f.service_id WHERE o.office_name = ?";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    if ($service !== 'All Services') {
        $sql .= " AND s.service_name = ?";
    }

    $sql .= " GROUP BY YEAR(f.created_at), MONTH(f.created_at)
              ORDER BY YEAR(f.created_at), MONTH(f.created_at)";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('sis', $office, $month, $service);
    } elseif ($month !== 'All Months' && $service === 'All Services') {
        $stmt->bind_param('si', $office, $month);
    } elseif ($month === 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('ss', $office, $service);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $data = [];

    while ($row = $result->fetch_assoc()) {
        $monthLabel = date("F Y", strtotime($row['month_year'] . "-01"));
        $labels[] = $monthLabel;
        $data[] = (int)$row['total_feedbacks'];
    }

    echo json_encode([
        'labels' => $labels,
        'data' => $data,
        'backgroundColor' => 'rgba(33, 150, 243, 0.4)',
        'borderColor' => '#1976d2'
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getSentimentDistribution') {
    $office = $_SESSION['office'];
    $service = $_POST['service'] ?? '';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT SUM(st.category = 'Positive') AS positive_count, SUM(st.category = 'Negative') AS negative_count, SUM(st.category = 'Neutral') AS neutral_count FROM sentiment_tbl st
            INNER JOIN feedback_tbl f ON st.feedback_id = f.feedback_id INNER JOIN office_tbl o ON o.office_id = f.office_id INNER JOIN service_tbl sv ON sv.service_id = f.service_id
            WHERE o.office_name = ?";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    
    if ($service !== 'All Services') {
        $sql .= " AND sv.service_name = ?";
    }

    $stmt = $conn->prepare($sql);
    
    if ($month !== 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('sis', $office, $month, $service);
    } elseif ($month !== 'All Months' && $service === 'All Services') {
        $stmt->bind_param('si', $office, $month);
    } elseif ($month === 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('ss', $office, $service);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    echo json_encode([
        'Positive' => (int)$data['positive_count'],
        'Negative' => (int)$data['negative_count'],
        'Neutral' => (int)$data['neutral_count']
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getClientType') {
    $office = $_SESSION['office'];
    $service = $_POST['service'] ?? '';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT f.client_type, COUNT(*) AS total FROM feedback_tbl f INNER JOIN office_tbl o ON o.office_id = f.office_id
            INNER JOIN service_tbl s ON s.service_id = f.service_id WHERE o.office_name = ?";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    if ($service !== 'All Services') {
        $sql .= " AND s.service_name = ?";
    }

    $sql .= " GROUP BY client_type";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('sis', $office, $month, $service);
    } elseif ($month !== 'All Months' && $service === 'All Services') {
        $stmt->bind_param('si', $office, $month);
    } elseif ($month === 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('ss', $office, $service);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $clientTypes = [];
    $counts = [];

    while ($row = $result->fetch_assoc()) {
        $clientTypes[] = $row['client_type'];
        $counts[] = (int)$row['total'];
    }

    echo json_encode([
        'labels' => $clientTypes,
        'data' => $counts
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getTopSuggestions') {
    $office  = $_SESSION['office'];
    $service = $_POST['service'] ?? 'All Services';
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT sv.service_name as service, f.suggestions, f.created_at FROM feedback_tbl f JOIN sentiment_tbl st ON f.feedback_id = st.feedback_id INNER JOIN service_tbl sv
            ON sv.service_id = f.service_id INNER JOIN office_tbl o ON o.office_id = f.office_id WHERE o.office_name = ? AND f.suggestions IS NOT NULL AND f.suggestions != ''
            AND st.category IN ('negative')";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }
    
    if ($service !== 'All Services') {
        $sql .= " AND sv.service_name = ?";
    }

    $sql .= " ORDER BY sv.service_name ASC LIMIT 5";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('sis', $office, $month, $service);
    } elseif ($month !== 'All Months' && $service === 'All Services') {
        $stmt->bind_param('si', $office, $month);
    } elseif ($month === 'All Months' && $service !== 'All Services') {
        $stmt->bind_param('ss', $office, $service);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $suggestions = [];
    while ($row = $result->fetch_assoc()) {
        $suggestions[] = [
            'service_name'    => $row['service'],
            'suggestion_text' => $row['suggestions'],
            'created_at'  => $row['created_at']
        ];
    }

    echo json_encode(['suggestions' => $suggestions]);

    $stmt->close();
    $conn->close();
    exit;
}

if (isset($_POST['action']) && $_POST['action'] === 'getServiceReviews') {
    $office = $_SESSION['office'];
    $month = $_POST['month'] ?? 'All Months';

    $sql = "SELECT s.service_name, COUNT(f.feedback_id) AS total_feedbacks FROM feedback_tbl f INNER JOIN service_tbl s ON s.service_id = f.service_id
            INNER JOIN office_tbl o ON o.office_id = f.office_id WHERE o.office_name = ?";

    if ($month !== 'All Months') {
        $sql .= " AND MONTH(f.created_at) = ? AND YEAR(f.created_at) = YEAR(CURRENT_DATE())";
    }

    $sql .= " GROUP BY s.service_name ORDER BY total_feedbacks DESC";

    $stmt = $conn->prepare($sql);

    if ($month !== 'All Months') {
        $stmt->bind_param('si', $office, $month);
    } else {
        $stmt->bind_param('s', $office);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $services = [];

    while ($row = $result->fetch_assoc()) {
        $services[] = [
            'service_name' => $row['service_name'],
            'total_feedbacks' => (int)$row['total_feedbacks']
        ];
    }

    echo json_encode(['services' => $services]);

    $stmt->close();
    $conn->close();
    exit;
}
?>