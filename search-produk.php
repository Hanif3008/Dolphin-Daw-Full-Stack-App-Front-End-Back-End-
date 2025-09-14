<?php
header('Content-Type: application/json');

// Koneksi database
include 'db_connection.php';

// Response array
$response = ['success' => false, 'message' => '', 'products' => []];

try {
    // Validasi parameter search
    if (!isset($_GET['search']) || empty(trim($_GET['search']))) {
        throw new Exception('Search term tidak boleh kosong');
    }

    $searchTerm = '%' . trim($_GET['search']) . '%';

    // Query search dengan prepared statement
    $stmt = $conn->prepare("SELECT * FROM tb_allproduk 
                           WHERE nama_produk LIKE ? 
                           ORDER BY id_allproduk DESC");
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $response['products'][] = $row;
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
