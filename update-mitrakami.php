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
    if (!isset($_POST['paragraf_mitrakami']) || empty(trim($_POST['paragraf_mitrakami']))) {
        throw new Exception('Paragraf tidak boleh kosong!');
    }

    $paragraf_mitrakami = trim($_POST['paragraf_mitrakami']);
    $wordCount = count(array_filter(explode(' ', $paragraf_mitrakami), function ($word) {
        return !empty(trim($word));
    }));

    if ($wordCount <= 10) {
        throw new Exception('Paragraf harus lebih dari 10 kata!');
    }

    // Update database
    $stmt = $conn->prepare("UPDATE tb_mitrakami SET paragraf_mitrakami = ? LIMIT 1");
    $stmt->bind_param("s", $paragraf_mitrakami);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Paragraf mitra kami berhasil diperbarui!';
    } else {
        throw new Exception('Gagal memperbarui database: ' . $conn->error);
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);