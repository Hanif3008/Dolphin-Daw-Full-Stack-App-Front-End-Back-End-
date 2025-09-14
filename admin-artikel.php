<?php
include 'cek-session.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/admin.css" />
    <link rel="stylesheet" href="./css/admin-dealer.css" />
    <link rel="stylesheet" href="./css/admin-produk.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Admin Artikel Page</title>
</head>

<body>
    <!-- Navigation Bar -->
    <header class="navigation-bar" id="admin-pages">
        <div class="navbar-left">
            <a href="admin.php"><img src="./images/Logo-Dolphin-Sound-PNG-Samping.png" alt="" /></a>
        </div>
        <div class="navbar-right">
            <div class="admin-user">
                <a href="admin-profile.php">
                    <ion-icon name="person-circle-outline"></ion-icon>
                </a>
                <div class="admin-user-name">
                    <h3>Rizki Hanif</h3>
                    <p>Admin</p>
                </div>
            </div>
        </div>
    </header>
    <!-- Navigation Bar -->
    <!-- Hero Admin Page -->
    <div class="hero-pages" id="admin-page">
        <div class="hero-pages" id="admin-page">
            <div class="admin-home-page">
                <div class="admin-edit-all-menu">
                    <h2><a href="admin.php">Home</a></h2>
                    <h2><a href="admin-produk.php">Produk</a></h2>
                    <h2><a href="admin-dealer.php">Dealer</a></h2>
                    <h2><a href="admin-artikel.php">Artikel</a></h2>
                    <h2><a href="admin-tentangkami.php">Tentang Kami</a></h2>
                    <h2><a href="admin-testimoni.php">Testimoni</a></h2>
                </div>
            </div>
            <?php
            include 'db_connection.php';

            // Pagination settings
            $limit = 10;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($page - 1) * $limit;

            // Hitung total data
            $total_query = "SELECT COUNT(*) as total FROM tb_artikel";
            $total_result = $conn->query($total_query);
            $total_data = $total_result->fetch_assoc()['total'];
            $total_pages = ceil($total_data / $limit);

            // Ambil data dengan pagination
            $sql = "SELECT * FROM tb_artikel ORDER BY id_artikel DESC LIMIT $limit OFFSET $offset";
            $result = $conn->query($sql);

            $conn->close();
            ?>

            <div class="admin-home-edit">
                <div class="admin-home-page-title">
                    <h3 class="home-page-target">Artikel Page Edit</h3>
                </div>
                <div class="all-produk-wrapper">
                    <div class="all-produk-items" id="admin-dealer">
                        <div class="search-wrapper"
                            style="margin-bottom:15px; display:flex; align-items:center; gap:8px; width: 100%;">

                            <input type="text" id="searchInput" placeholder="Cari judul artikel..."
                                style="padding:8px 12px; border:1px solid #ccc; border-radius:6px; width:100%; outline:none; font-size:14px;">

                            <button type="button"
                                style="padding:8px 14px; background:#061626; color:#fff; border:none; border-radius:6px; cursor:pointer; font-size:14px; width: 150px;">
                                Cari
                            </button>
                        </div>

                        <table>
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Artikel</th>
                                    <th>Tanggal Publish</th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="artikelTableBody">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php $counter = $offset + 1; ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $counter++; ?></td>
                                            <td><?php echo htmlspecialchars($row['judul_artikel']); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_artikel'])); ?></td>
                                            <td class="lihat-selengkapnya">
                                                <a href="admin-artikel-detail.php?id=<?php echo $row['id_artikel']; ?>">Lihat
                                                    Selengkapnya</a>
                                            </td>
                                            <td>
                                                <button type="button" class="btn-delete"
                                                    onclick="deleteArtikel(<?php echo $row['id_artikel']; ?>)">
                                                    delete
                                                    <ion-icon name="trash-outline"></ion-icon>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center;">Tidak ada data artikel</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="all-produk-pagination">
                            <ul class="pagination">
                                <li class="<?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                    <a href="?page=<?php echo $page - 1; ?>" aria-label="Previous">«</a>
                                </li>

                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="<?php echo $i == $page ? 'active' : ''; ?>">
                                        <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>

                                <li class="<?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                    <a href="?page=<?php echo $page + 1; ?>" aria-label="Next">»</a>
                                </li>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Form Tambah Artikel -->
                <div class="add-produk-wrapper">
                    <div class="add-produk-wrapper-title">
                        <h2>Form Tambah Data Artikel</h2>
                    </div>
                    <form id="formAddArtikel" class="form-add-produk" enctype="multipart/form-data">
                        <div class="add-input-form">
                            <label for="judul_artikel">Judul Artikel</label>
                            <input type="text" id="judul_artikel" name="judul_artikel"
                                placeholder="Masukan Judul Artikel . . ." required />
                        </div>
                        <div class="add-input-form">
                            <label for="foto_artikel">Foto Artikel</label>
                            <input type="file" id="foto_artikel" name="foto_artikel" accept=".jpg,.jpeg,.png"
                                required />
                        </div>
                        <div class="add-input-form">
                            <label for="paragraf1_artikel">Paragraf 1</label>
                            <textarea id="paragraf1_artikel" name="paragraf1_artikel"
                                placeholder="Masukan Paragraf 1 . . ." required></textarea>
                        </div>
                        <div class="add-input-form">
                            <label for="paragraf2_artikel">Paragraf 2 (Opsional)</label>
                            <textarea id="paragraf2_artikel" name="paragraf2_artikel"
                                placeholder="Masukan Paragraf 2 . . ."></textarea>
                        </div>
                        <div class="add-input-form">
                            <label for="paragraf3_artikel">Paragraf 3 (Opsional)</label>
                            <textarea id="paragraf3_artikel" name="paragraf3_artikel"
                                placeholder="Masukan Paragraf 3 . . ."></textarea>
                        </div>
                        <div class="button-add">
                            <button type="submit">Konfirmasi Data Artikel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Admin Page -->
    <!-- Footer -->
    <!-- copyright -->
    <div class="copyright-container">
        <div class="copyright-text">
            &copy; <span class="copyright-year">2025</span>
            dolphindaw. All rights reserved.
        </div>
    </div>
    <!-- copyright -->

    <!-- SCRIPT FOR ARTIKEL SEARCH -->
    <script>
        document.getElementById("searchInput").addEventListener("keyup", function() {
            let keyword = this.value;

            let xhr = new XMLHttpRequest();
            xhr.open("GET", "search-artikel.php?keyword=" + encodeURIComponent(keyword), true);
            xhr.onload = function() {
                if (this.status === 200) {
                    document.getElementById("artikelTableBody").innerHTML = this.responseText;
                }
            };
            xhr.send();
        });
    </script>
    <!-- SCRIPT FOR ARTIKEL SEARCH -->

    <!-- SCRIPT FOR THIS PAGE -->

    <script>
        // Form Tambah Artikel
        document.getElementById('formAddArtikel').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi Judul
            const judul = document.getElementById('judul_artikel').value.trim();
            if (judul === '') {
                alert('Judul artikel tidak boleh kosong!');
                return;
            }

            // Validasi Foto
            const fotoInput = document.getElementById('foto_artikel');
            const fotoFile = fotoInput.files[0];

            if (!fotoFile) {
                alert('Foto artikel harus diupload!');
                return;
            }

            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/png'];
            if (!allowedTypes.includes(fotoFile.type)) {
                alert('File harus berupa JPG atau PNG!');
                return;
            }

            // Validasi ukuran file (max 2MB)
            if (fotoFile.size > 2 * 1024 * 1024) {
                alert('File gambar terlalu besar! Maksimal 2MB.');
                return;
            }

            // Validasi Paragraf 1
            const paragraf1 = document.getElementById('paragraf1_artikel').value.trim();
            if (paragraf1 === '') {
                alert('Paragraf 1 tidak boleh kosong!');
                return;
            }

            // Konfirmasi
            if (confirm('Apakah Anda yakin ingin menambah artikel ini?')) {
                const formData = new FormData(this);

                fetch('add-artikel.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            document.getElementById('formAddArtikel').reset();
                            location.reload(); // Reload page untuk update tabel
                        } else {
                            alert('❌ ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('❌ Terjadi kesalahan!');
                    });
            }
        });

        // Function Delete Artikel
        function deleteArtikel(id) {
            if (confirm('Apakah Anda yakin ingin menghapus artikel ini?')) {
                fetch('delete-artikel.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'id=' + id
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            location.reload(); // Reload page untuk update tabel
                        } else {
                            alert('❌ ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('❌ Terjadi kesalahan!');
                    });
            }
        }
    </script>


    <!-- SCRIPT FOR THIS PAGE -->


    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>
</body>

</html>