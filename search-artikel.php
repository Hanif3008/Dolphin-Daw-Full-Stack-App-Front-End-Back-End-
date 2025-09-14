<?php
include 'db_connection.php';

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$keyword = $conn->real_escape_string($keyword);

$sql = "SELECT * FROM tb_artikel 
        WHERE judul_artikel LIKE '%$keyword%' 
        ORDER BY id_artikel DESC 
        LIMIT 20";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $counter = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $counter++ . "</td>
                <td>" . htmlspecialchars($row['judul_artikel']) . "</td>
                <td>" . date('d-m-Y', strtotime($row['tanggal_artikel'])) . "</td>
                <td class='lihat-selengkapnya'>
                    <a href='admin-artikel-detail.php?id=" . $row['id_artikel'] . "'>Lihat Selengkapnya</a>
                </td>
                <td>
                    <button type='button' class='btn-delete' onclick='deleteArtikel(" . $row['id_artikel'] . ")'>
                        delete <ion-icon name=\"trash-outline\"></ion-icon>
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5' style='text-align:center;'>Tidak ada artikel ditemukan</td></tr>";
}

$conn->close();
