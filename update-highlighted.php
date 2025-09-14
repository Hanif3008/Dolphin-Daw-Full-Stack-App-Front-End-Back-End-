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
    if (!isset($_POST['vp_paragraf']) || empty(trim($_POST['vp_paragraf']))) {
        throw new Exception('Paragraf tidak boleh kosong!');
    }

    $vp_paragraf = trim($_POST['vp_paragraf']);
    $wordCount = count(array_filter(explode(' ', $vp_paragraf), function ($word) {
        return !empty(trim($word));
    }));

    if ($wordCount <= 10) {
        throw new Exception('Paragraf harus lebih dari 10 kata!');
    }

    // Handle file uploads
    $uploadedFiles = [];
    $allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];

    foreach (['video_product1', 'video_product2', 'video_product3'] as $videoField) {
        if (isset($_FILES[$videoField]) && $_FILES[$videoField]['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES[$videoField];

            // Validasi tipe file
            if (!in_array($file['type'], $allowedVideoTypes)) {
                throw new Exception('File ' . $videoField . ' harus berupa video!');
            }

            // Validasi ukuran file (max 50MB)
            if ($file['size'] > 50 * 1024 * 1024) {
                throw new Exception('File ' . $videoField . ' terlalu besar! Maksimal 50MB.');
            }

            // Generate unique filename
            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFilename = 'videos/' . uniqid() . '.' . $fileExtension;

            // Create videos directory if not exists
            if (!is_dir('videos')) {
                mkdir('videos', 0755, true);
            }

            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $newFilename)) {
                $uploadedFiles[$videoField] = $newFilename;
            } else {
                throw new Exception('Gagal mengupload file ' . $videoField);
            }
        }
    }

    // Update database
    $sql = "UPDATE tb_highlighted_product SET vp_paragraf = ?";
    $types = "s";
    $params = [$vp_paragraf];

    foreach (['video_product1', 'video_product2', 'video_product3'] as $field) {
        if (isset($uploadedFiles[$field])) {
            $sql .= ", $field = ?";
            $types .= "s";
            $params[] = $uploadedFiles[$field];
        }
    }

    // Asumsi update record pertama
    $sql .= " LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Data highlighted product berhasil diperbarui!';
    } else {
        throw new Exception('Gagal memperbarui database: ' . $conn->error);
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
