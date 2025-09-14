<?php
header('Content-Type: application/json');

// Koneksi database
include 'db_connection.php';

// Response array
$response = ['success' => false, 'message' => '', 'testimonis' => []];

try {
    // Pagination settings
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 6;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Hitung total data
    $total_query = "SELECT COUNT(*) as total FROM tb_testimoni";
    $total_result = $conn->query($total_query);
    $total_data = $total_result->fetch_assoc()['total'];
    $total_pages = ceil($total_data / $limit);

    // Ambil data dengan pagination
    $sql = "SELECT * FROM tb_testimoni ORDER BY id_testimoni DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response['testimonis'][] = $row;
        }
        $response['success'] = true;
        $response['totalData'] = $total_data;
        $response['totalPages'] = $total_pages;
        $response['currentPage'] = $page;
        $response['start'] = $offset + 1;
        $response['end'] = min($offset + $limit, $total_data);
    } else {
        $response['success'] = true;
        $response['message'] = 'Tidak ada data testimoni';
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
