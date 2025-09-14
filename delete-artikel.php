<?php
header('Content-Type: application/json');

// Koneksi database
include 'db_connection.php';

// Response array
$response = ['success' => false, 'message' => ''];

try {
    // Validasi method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method!');
    }

    // Validasi ID
    if (!isset($_POST['id']) || empty($_POST['id'])) {
        throw new Exception('ID artikel tidak valid!');
    }

    $id = (int)$_POST['id'];

    // Hapus dari database
    $stmt = $conn->prepare("DELETE FROM tb_artikel WHERE id_artikel = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Artikel berhasil dihapus!';
    } else {
        throw new Exception('Gagal menghapus data dari database!');
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
