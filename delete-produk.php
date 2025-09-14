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
        throw new Exception('ID produk tidak valid!');
    }

    $id = (int)$_POST['id'];

    // Ambil data video untuk dihapus filenya
    $stmt = $conn->prepare("SELECT video_produk FROM tb_allproduk WHERE id_allproduk = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $video_path = $data['video_produk'];

        // Hapus file video jika ada
        if (file_exists($video_path)) {
            unlink($video_path);
        }
    }

    // Hapus dari database
    $stmt = $conn->prepare("DELETE FROM tb_allproduk WHERE id_allproduk = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Produk berhasil dihapus!';
    } else {
        throw new Exception('Gagal menghapus data dari database!');
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
