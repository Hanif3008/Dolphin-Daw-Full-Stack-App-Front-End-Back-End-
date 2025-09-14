<?php
header('Content-Type: application/json');

// Koneksi database
include 'db_connection.php';

// Response array
$response = ['success' => false, 'message' => '', 'dealers' => []];

try {
    // Validasi parameter search
    if (!isset($_GET['search']) || empty(trim($_GET['search']))) {
        throw new Exception('Search term tidak boleh kosong');
    }

    $searchTerm = '%' . trim($_GET['search']) . '%';

    // Query search hanya di nama_dealer dan kota_dealer
    $stmt = $conn->prepare("SELECT * FROM tb_datadealer 
                           WHERE nama_dealer LIKE ? 
                           OR kota_dealer LIKE ? 
                           ORDER BY id_datadealer DESC");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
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
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
