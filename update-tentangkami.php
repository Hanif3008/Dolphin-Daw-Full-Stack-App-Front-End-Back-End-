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
    if (!isset($_POST['paragraf_tentangkami']) || empty(trim($_POST['paragraf_tentangkami']))) {
        throw new Exception('Paragraf tidak boleh kosong!');
    }

    $paragraf_tentangkami = trim($_POST['paragraf_tentangkami']);
    $wordCount = count(array_filter(explode(' ', $paragraf_tentangkami), function($word) {
        return !empty(trim($word));
    }));

    if ($wordCount <= 10) {
        throw new Exception('Paragraf harus lebih dari 10 kata!');
    }

    // Handle file upload
    $video_tentangkami = null;
    if (isset($_FILES['video_tentangkami']) && $_FILES['video_tentangkami']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['video_tentangkami'];
        $allowedExtensions = ['mp4', 'webm', 'ogg'];
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        // Validasi file type
        if (!in_array($fileExtension, $allowedExtensions)) {
            throw new Exception('File video harus berupa MP4, WebM, atau OGG!');
        }

        // Validasi ukuran file (max 50MB)
        if ($file['size'] > 50 * 1024 * 1024) {
            throw new Exception('File video terlalu besar! Maksimal 50MB.');
        }

        // Generate unique filename
        $video_tentangkami = 'videos/tentangkami/' . uniqid() . '.' . $fileExtension;

        // Create directory if not exists
        if (!is_dir('videos/tentangkami')) {
            mkdir('videos/tentangkami', 0755, true);
        }

        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $video_tentangkami)) {
            throw new Exception('Gagal mengupload file video!');
        }
    }

    // Update database
    if ($video_tentangkami) {
        // Update dengan video baru
        $stmt = $conn->prepare("UPDATE tb_tentangkami SET paragraf_tentangkami = ?, video_tentangkami = ? LIMIT 1");
        $stmt->bind_param("ss", $paragraf_tentangkami, $video_tentangkami);
    } else {
        // Update tanpa mengubah video
        $stmt = $conn->prepare("UPDATE tb_tentangkami SET paragraf_tentangkami = ? LIMIT 1");
        $stmt->bind_param("s", $paragraf_tentangkami);
    }

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Data tentang kami berhasil diperbarui!';
    } else {
        throw new Exception('Gagal memperbarui database: ' . $conn->error);
    }

    $stmt->close();

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
?>