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
    $requiredFields = ['nama_dealer', 'alamat_dealer', 'kota_dealer', 'kontak_dealer'];

    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            throw new Exception(ucfirst(str_replace('_', ' ', $field)) . ' tidak boleh kosong!');
        }
    }

    $nama_dealer = trim($_POST['nama_dealer']);
    $alamat_dealer = trim($_POST['alamat_dealer']);
    $kota_dealer = trim($_POST['kota_dealer']);
    $kontak_dealer = trim($_POST['kontak_dealer']);

    // Insert ke database
    $stmt = $conn->prepare("INSERT INTO tb_datadealer (nama_dealer, alamat_dealer, kota_dealer, kontak_dealer) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama_dealer, $alamat_dealer, $kota_dealer, $kontak_dealer);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Dealer berhasil ditambahkan!';
    } else {
        throw new Exception('Gagal menyimpan data ke database!');
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
