<?php
header('Content-Type: application/json');

// Koneksi database
include 'db_connection.php';

// Response array
$response = ['success' => false, 'message' => '', 'dealers' => [], 'totalPages' => 0];

try {
    // Pagination settings
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 9;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Build query berdasarkan filter
    $sql = "SELECT * FROM tb_datadealer WHERE 1=1";
    $countSql = "SELECT COUNT(*) as total FROM tb_datadealer WHERE 1=1";
    $params = [];
    $types = "";

    // Filter kota
    if (isset($_GET['city']) && !empty(trim($_GET['city']))) {
        $sql .= " AND kota_dealer = ?";
        $countSql .= " AND kota_dealer = ?";
        $params[] = trim($_GET['city']);
        $types .= "s";
    }

    // Filter search (hanya search di nama_dealer)
    if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
        $sql .= " AND nama_dealer LIKE ?";
        $countSql .= " AND nama_dealer LIKE ?";
        $params[] = '%' . trim($_GET['search']) . '%';
        $types .= "s";
    }

    $sql .= " ORDER BY kota_dealer, nama_dealer LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";

    // Hitung total data untuk pagination
    $stmtCount = $conn->prepare($countSql);

    if (!empty($params) && count($params) > 2) {
        // Remove limit and offset params for count query
        $countParams = array_slice($params, 0, count($params) - 2);
        $countTypes = substr($types, 0, -2);
        $stmtCount->bind_param($countTypes, ...$countParams);
    }

    $stmtCount->execute();
    $totalResult = $stmtCount->get_result();
    $totalData = $totalResult->fetch_assoc()['total'];
    $totalPages = ceil($totalData / $limit);

    $response['totalPages'] = $totalPages;

    // Prepare and execute query untuk data
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response['dealers'][] = $row;
        }
        $response['success'] = true;
        $response['message'] = 'Data ditemukan';
    } else {
        $response['success'] = true;
        $response['message'] = 'Tidak ada data yang ditemukan';
    }

    $stmt->close();
    $stmtCount->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);