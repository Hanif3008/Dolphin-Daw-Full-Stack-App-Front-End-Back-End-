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

    // Validasi Nama Produk
    if (!isset($_POST['nama_produk']) || empty(trim($_POST['nama_produk']))) {
        throw new Exception('Nama produk tidak boleh kosong!');
    }

    $nama_produk = trim($_POST['nama_produk']);

    // Validasi File Video
    if (!isset($_FILES['video_produk']) || $_FILES['video_produk']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Video produk harus diupload!');
    }

    $videoFile = $_FILES['video_produk'];

    // Validasi tipe file
    $allowedTypes = ['video/mp4', 'video/webm', 'video/ogg'];
    if (!in_array($videoFile['type'], $allowedTypes)) {
        throw new Exception('File harus berupa video (MP4, WebM, atau OGG)!');
    }

    // Validasi ukuran file (max 50MB)
    if ($videoFile['size'] > 50 * 1024 * 1024) {
        throw new Exception('File video terlalu besar! Maksimal 50MB.');
    }

    // Upload file
    $uploadDir = 'videos/produk/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileExtension = pathinfo($videoFile['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $fileExtension;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($videoFile['tmp_name'], $filepath)) {
        // Insert ke database
        $stmt = $conn->prepare("INSERT INTO tb_allproduk (nama_produk, video_produk) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama_produk, $filepath);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Produk berhasil ditambahkan!';
        } else {
            throw new Exception('Gagal menyimpan data ke database!');
        }

        $stmt->close();
    } else {
        throw new Exception('Gagal mengupload file video!');
    }
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
