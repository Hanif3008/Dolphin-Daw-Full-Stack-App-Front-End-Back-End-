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

    // Validasi Social Media Links
    $socialFields = [
        'footer_facebook',
        'footer_instagram',
        'footer_tiktok',
        'footer_youtube',
        'footer_twitter'
    ];

    foreach ($socialFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            throw new Exception(ucfirst(str_replace('footer_', '', $field)) . ' tidak boleh kosong!');
        }

        // Validasi URL
        if (!filter_var($_POST[$field], FILTER_VALIDATE_URL)) {
            throw new Exception(ucfirst(str_replace('footer_', '', $field)) . ' harus berupa URL yang valid!');
        }
    }

    // Validasi Item Fields
    $itemFields = [
        'footer_itemproduk1',
        'footer_itemproduk2',
        'footer_itemproduk3',
        'footer_itemproduk4',
        'footer_itemdealer1',
        'footer_itemdealer2',
        'footer_itemdealer3',
        'footer_itemdealer4'
    ];

    foreach ($itemFields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            throw new Exception(ucfirst(str_replace('footer_', '', $field)) . ' tidak boleh kosong!');
        }

        // Validasi max 25 kata
        $wordCount = count(array_filter(explode(' ', $_POST[$field]), function ($word) {
            return !empty(trim($word));
        }));

        if ($wordCount > 25) {
            throw new Exception(ucfirst(str_replace('footer_', '', $field)) . ' tidak boleh lebih dari 25 kata!');
        }
    }

    // Validasi Paragraf
    if (!isset($_POST['footer_paragraf']) || empty(trim($_POST['footer_paragraf']))) {
        throw new Exception('Paragraf footer tidak boleh kosong!');
    }

    $paragrafWordCount = count(array_filter(explode(' ', $_POST['footer_paragraf']), function ($word) {
        return !empty(trim($word));
    }));

    if ($paragrafWordCount <= 10) {
        throw new Exception('Paragraf footer harus lebih dari 10 kata!');
    }

    // Prepare SQL update
    $fields = [];
    $values = [];
    $types = '';

    foreach ($_POST as $key => $value) {
        if (strpos($key, 'footer_') === 0) {
            $fields[] = "$key = ?";
            $values[] = trim($value);
            $types .= 's';
        }
    }

    $sql = "UPDATE tb_footer SET " . implode(', ', $fields) . " LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['message'] = 'Data footer berhasil diperbarui!';
    } else {
        throw new Exception('Gagal memperbarui database: ' . $conn->error);
    }

    $stmt->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
