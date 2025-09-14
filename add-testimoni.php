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
    $requiredFields = ['nama_testimoni', 'produk_testimoni', 'rating_testimoni', 'komentar_testimoni'];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            throw new Exception(ucfirst(str_replace('_', ' ', $field)) . ' tidak boleh kosong!');
        }
    }

    $nama_testimoni = trim($_POST['nama_testimoni']);
    $produk_testimoni = trim($_POST['produk_testimoni']);
    $rating_testimoni = (int)trim($_POST['rating_testimoni']);
    $komentar_testimoni = trim($_POST['komentar_testimoni']);

    // Validasi nama (max 30 kata)
    $namaWordCount = count(array_filter(explode(' ', $nama_testimoni), function ($word) {
        return !empty(trim($word));
    }));

    if ($namaWordCount > 30) {
        throw new Exception('Nama client tidak boleh lebih dari 30 kata!');
    }

    // Validasi rating (1-5)
    if ($rating_testimoni < 1 || $rating_testimoni > 5) {
        throw new Exception('Rating harus antara 1-5!');
    }


    // Handle file upload
    $foto_testimoni = null;
    if (isset($_FILES['foto_testimoni']) && $_FILES['foto_testimoni']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['foto_testimoni'];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // Validasi file type
        if (!in_array($fileExtension, $allowedExtensions)) {
            throw new Exception('File harus berupa gambar (JPG, PNG, GIF, WebP)!');
        }

        // Validasi ukuran file (max 2MB)
        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception('File gambar terlalu besar! Maksimal 2MB.');
        }

        // Generate unique filename
        $foto_testimoni = 'images/testimoni/' . uniqid() . '.' . $fileExtension;

        // Create directory if not exists
        if (!is_dir('images/testimoni')) {
            mkdir('images/testimoni', 0755, true);
        }

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $foto_testimoni)) {
            throw new Exception('Gagal mengupload file gambar!');
        }
    }

    // Insert ke database
    if ($foto_testimoni) {
        $stmt = $conn->prepare("INSERT INTO tb_testimoni (nama_testimoni, produk_testimoni, rating_testimoni, komentar_testimoni, foto_testimoni) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiss", $nama_testimoni, $produk_testimoni, $rating_testimoni, $komentar_testimoni, $foto_testimoni);
    } else {
        $stmt = $conn->prepare("INSERT INTO tb_testimoni (nama_testimoni, produk_testimoni, rating_testimoni, komentar_testimoni) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $nama_testimoni, $produk_testimoni, $rating_testimoni, $komentar_testimoni);
    }

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Testimoni berhasil ditambahkan!';
    } else {
        throw new Exception('Gagal menyimpan data ke database!');
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
