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

    // Validasi paragraf
    if (!isset($_POST['paragraf_landingproduk']) || empty(trim($_POST['paragraf_landingproduk']))) {
        throw new Exception('Paragraf tidak boleh kosong!');
    }

    $paragraf_landingproduk = trim($_POST['paragraf_landingproduk']);
    $wordCount = count(array_filter(explode(' ', $paragraf_landingproduk), function ($word) {
        return !empty(trim($word));
    }));

    if ($wordCount <= 10) {
        throw new Exception('Paragraf harus lebih dari 10 kata!');
    }

    // Update database
    $stmt = $conn->prepare("UPDATE tb_landingproduk SET paragraf_landingproduk = ? LIMIT 1");
    $stmt->bind_param("s", $paragraf_landingproduk);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Paragraf landing produk berhasil diperbarui!';
    } else {
        throw new Exception('Gagal memperbarui database: ' . $conn->error);
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);