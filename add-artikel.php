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

    // Validasi required fields
    if (!isset($_POST['judul_artikel']) || empty(trim($_POST['judul_artikel']))) {
        throw new Exception('Judul artikel tidak boleh kosong!');
    }

    if (!isset($_POST['paragraf1_artikel']) || empty(trim($_POST['paragraf1_artikel']))) {
        throw new Exception('Paragraf 1 tidak boleh kosong!');
    }

    // Validasi file upload
    if (!isset($_FILES['foto_artikel']) || $_FILES['foto_artikel']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Foto artikel harus diupload!');
    }

    $judul_artikel = trim($_POST['judul_artikel']);
    $paragraf1_artikel = trim($_POST['paragraf1_artikel']);
    $paragraf2_artikel = isset($_POST['paragraf2_artikel']) ? trim($_POST['paragraf2_artikel']) : '';
    $paragraf3_artikel = isset($_POST['paragraf3_artikel']) ? trim($_POST['paragraf3_artikel']) : '';
    $tanggal_artikel = date('Y-m-d H:i:s');

    $file = $_FILES['foto_artikel'];
    $allowedExtensions = ['jpg', 'jpeg', 'png'];
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Validasi file type
    if (!in_array($fileExtension, $allowedExtensions)) {
        throw new Exception('File harus berupa JPG atau PNG!');
    }

    // Validasi ukuran file (max 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception('File gambar terlalu besar! Maksimal 2MB.');
    }

    // Upload file
    $foto_artikel = 'images/artikel/' . uniqid() . '.' . $fileExtension;

    // Create directory if not exists
    if (!is_dir('images/artikel')) {
        mkdir('images/artikel', 0755, true);
    }

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $foto_artikel)) {
        throw new Exception('Gagal mengupload file gambar!');
    }

    // Insert ke database
    $stmt = $conn->prepare("INSERT INTO tb_artikel (judul_artikel, tanggal_artikel, paragraf1_artikel, paragraf2_artikel, paragraf3_artikel, foto_artikel) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $judul_artikel, $tanggal_artikel, $paragraf1_artikel, $paragraf2_artikel, $paragraf3_artikel, $foto_artikel);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Artikel berhasil ditambahkan!';
    } else {
        throw new Exception('Gagal menyimpan data ke database!');
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
