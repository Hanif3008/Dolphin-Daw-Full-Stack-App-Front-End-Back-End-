<?php
header('Content-Type: application/json');

// Koneksi database
include 'db_connection.php';

// Validasi input
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
    exit;
}

// Cek field mana yang diupdate
$field = '';
$value = '';

if (isset($_POST['p_landingpage'])) {
    $field = 'p_landingpage';
    $value = trim($_POST['p_landingpage']);
} elseif (isset($_POST['p_ourproduct'])) {
    $field = 'p_ourproduct';
    $value = trim($_POST['p_ourproduct']);
} elseif (isset($_POST['p_homereview'])) {
    $field = 'p_homereview';
    $value = trim($_POST['p_homereview']);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Tidak ada data yang dikirim!'
    ]);
    exit;
}

// Validasi: tidak boleh kosong
if (empty($value)) {
    echo json_encode([
        'success' => false,
        'message' => 'Paragraf tidak boleh kosong!'
    ]);
    exit;
}

// Validasi: minimal 10 kata
$wordCount = count(array_filter(explode(' ', $value), function ($word) {
    return !empty(trim($word));
}));

if ($wordCount < 10) {
    echo json_encode([
        'success' => false,
        'message' => 'Paragraf harus minimal 10 kata!'
    ]);
    exit;
}

// Update database menggunakan prepared statement
$stmt = $conn->prepare("UPDATE tb_home_paragraf SET $field = ? WHERE id_home_paragraf = ?");
$stmt->bind_param("si", $value, $id);

// Asumsi kita update record dengan ID 1, sesuaikan jika perlu
$id = 1;

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Data ' . $field . ' berhasil diperbarui!'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Gagal memperbarui data: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();
