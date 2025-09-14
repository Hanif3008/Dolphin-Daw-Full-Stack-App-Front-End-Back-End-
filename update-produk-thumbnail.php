<?php
header('Content-Type: application/json');

// Koneksi database
include 'db_connection.php';

// Validasi method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method!'
    ]);
    exit;
}

// Validasi required fields
$requiredFields = [
    'nama_produk',
    'tipe_produk',
    'driver_produk',
    'frekuensi_respons',
    'impedansi_produk',
    'sensitivitas_produk',
    'konektor_produk',
    'panjang_kabel_produk',
    'paragraf_produk'
];

foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo json_encode([
            'success' => false,
            'message' => ucfirst(str_replace('_', ' ', $field)) . ' tidak boleh kosong!'
        ]);
        exit;
    }
}

// Validasi word count untuk text fields
$textFields = [
    'nama_produk',
    'tipe_produk',
    'driver_produk',
    'frekuensi_respons',
    'impedansi_produk',
    'sensitivitas_produk',
    'konektor_produk',
    'panjang_kabel_produk'
];

foreach ($textFields as $field) {
    $value = trim($_POST[$field]);
    $wordCount = count(array_filter(explode(' ', $value), function ($word) {
        return !empty(trim($word));
    }));

    if ($wordCount > 20) {
        echo json_encode([
            'success' => false,
            'message' => ucfirst(str_replace('_', ' ', $field)) . ' tidak boleh lebih dari 20 kata!'
        ]);
        exit;
    }
}

// Validasi paragraf_produk
$paragraf = trim($_POST['paragraf_produk']);
$paragrafWordCount = count(array_filter(explode(' ', $paragraf), function ($word) {
    return !empty(trim($word));
}));

if ($paragrafWordCount <= 10) {
    echo json_encode([
        'success' => false,
        'message' => 'Paragraf produk harus lebih dari 10 kata!'
    ]);
    exit;
}

// Handle file upload
$foto_produk = null;
if (isset($_FILES['foto_produk']) && $_FILES['foto_produk']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['foto_produk'];
    $allowedExtensions = ['jpg', 'jpeg', 'png'];
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Validasi file type
    if (!in_array($fileExtension, $allowedExtensions)) {
        echo json_encode([
            'success' => false,
            'message' => 'File harus berupa JPG atau PNG!'
        ]);
        exit;
    }

    // Generate unique filename
    $foto_produk = 'uploads/' . uniqid() . '.' . $fileExtension;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $foto_produk)) {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal mengupload file!'
        ]);
        exit;
    }
}

// Update database
try {
    if ($foto_produk) {
        // Update dengan foto baru
        $stmt = $conn->prepare("UPDATE tb_produk_thumbnail SET 
            nama_produk = ?, tipe_produk = ?, driver_produk = ?, 
            frekuensi_respons = ?, impedansi_produk = ?, sensitivitas_produk = ?, 
            konektor_produk = ?, panjang_kabel_produk = ?, foto_produk = ?, 
            paragraf_produk = ? WHERE id_produk_thumbnail = ?");

        $stmt->bind_param(
            "ssssssssssi",
            $_POST['nama_produk'],
            $_POST['tipe_produk'],
            $_POST['driver_produk'],
            $_POST['frekuensi_respons'],
            $_POST['impedansi_produk'],
            $_POST['sensitivitas_produk'],
            $_POST['konektor_produk'],
            $_POST['panjang_kabel_produk'],
            $foto_produk,
            $_POST['paragraf_produk'],
            $id
        );
    } else {
        // Update tanpa mengubah foto
        $stmt = $conn->prepare("UPDATE tb_produk_thumbnail SET 
            nama_produk = ?, tipe_produk = ?, driver_produk = ?, 
            frekuensi_respons = ?, impedansi_produk = ?, sensitivitas_produk = ?, 
            konektor_produk = ?, panjang_kabel_produk = ?, 
            paragraf_produk = ? WHERE id_produk_thumbnail = ?");

        $stmt->bind_param(
            "sssssssssi",
            $_POST['nama_produk'],
            $_POST['tipe_produk'],
            $_POST['driver_produk'],
            $_POST['frekuensi_respons'],
            $_POST['impedansi_produk'],
            $_POST['sensitivitas_produk'],
            $_POST['konektor_produk'],
            $_POST['panjang_kabel_produk'],
            $_POST['paragraf_produk'],
            $id
        );
    }

    // Asumsi update record dengan ID 1
    $id = 1;

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Data produk berhasil diperbarui!'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal memperbarui data: ' . $conn->error
        ]);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
