<?php
include 'db_connection.php';

$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$total_query = "SELECT COUNT(*) as total FROM tb_artikel";
$total_result = $conn->query($total_query);
$total_data = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_data / $limit);

$sql = "SELECT * FROM tb_artikel ORDER BY id_artikel DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

function limit_words($string, $word_limit)
{
    $words = explode(" ", $string);
    return implode(" ", array_splice($words, 0, $word_limit));
}

// Artikel list
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="artikel-item">
                <div class="artikel-item-img">
                    <img src="' . htmlspecialchars($row['foto_artikel']) . '" 
                         alt="' . htmlspecialchars($row['judul_artikel']) . '" />
                </div>
                <div class="artikel-item-detail">
                    <h3>' . htmlspecialchars($row['judul_artikel']) . '</h3>
                    <p>' . limit_words(strip_tags($row['paragraf1_artikel']), 50) . '...</p>
                </div>
                <div class="artikel-item-button">
                    <a href="artikel-detail.php?id=' . $row['id_artikel'] . '">Learn More</a>
                </div>
            </div>';
    }
} else {
    echo "<p style='text-align:center;'>Belum ada artikel.</p>";
}

// Pagination
if ($total_pages > 1) {
    echo '<div class="all-produk-pagination"><ul class="pagination">';

    // Prev
    $prevClass = ($page <= 1) ? 'disabled' : '';
    echo '<li class="' . $prevClass . '"><a href="#" onclick="loadArtikel(' . ($page - 1) . ');return false;">«</a></li>';

    // Numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        $activeClass = ($i == $page) ? 'active' : '';
        echo '<li class="' . $activeClass . '"><a href="#" onclick="loadArtikel(' . $i . ');return false;">' . $i . '</a></li>';
    }

    // Next
    $nextClass = ($page >= $total_pages) ? 'disabled' : '';
    echo '<li class="' . $nextClass . '"><a href="#" onclick="loadArtikel(' . ($page + 1) . ');return false;">»</a></li>';

    echo '</ul></div>';
}

$conn->close();
