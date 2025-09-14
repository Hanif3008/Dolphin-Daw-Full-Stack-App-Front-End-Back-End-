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
    <link rel="stylesheet" href="./css/admin-produk.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Admin Produk Page</title>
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
            <!-- DB CONNECTION ALLPRODUK -->
            <?php
            include 'db_connection.php';

            // Pagination settings
            $limit = 10; // Jumlah data per halaman
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($page - 1) * $limit;

            // Hitung total data
            $total_query = "SELECT COUNT(*) as total FROM tb_allproduk";
            $total_result = $conn->query($total_query);
            $total_data = $total_result->fetch_assoc()['total'];
            $total_pages = ceil($total_data / $limit);

            // Ambil data dengan pagination
            $sql = "SELECT * FROM tb_allproduk ORDER BY id_allproduk DESC LIMIT $limit OFFSET $offset";
            $result = $conn->query($sql);
            ?>
            <!-- DB CONNECTION ALLPRODUK -->
            <div class="admin-home-edit">
                <div class="admin-home-page-title">
                    <h3 class="home-page-target">Produk Admin Edit</h3>
                </div>
                <div class="all-produk-wrapper">
                    <!-- Search Bar -->
                    <div class="search-bar" style="margin-bottom: 20px;">
                        <input type="text" id="searchProduk" placeholder="Cari produk..."
                            style="padding: 10px; width: 100%; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;"
                            onkeyup="searchProducts()">
                        <button onclick="searchProducts()"
                            style="padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">
                            Cari
                        </button>
                    </div>

                    <div class="all-produk-items">
                        <table id="produkTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Video Produk</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="produkTableBody">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php $counter = $offset + 1; ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $counter++; ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_produk']); ?></td>
                                            <td>
                                                <div class="video-container">
                                                    <video class="video-player">
                                                        <source src="<?php echo htmlspecialchars($row['video_produk']); ?>"
                                                            type="video/mp4" />
                                                    </video>
                                                    <div class="play-button">▶</div>
                                                </div>
                                            </td>
                                            <td class="delete-button">
                                                <button class="produk-admin-button"
                                                    onclick="deleteProduct(<?php echo $row['id_allproduk']; ?>)">
                                                    <ion-icon name="trash-outline"></ion-icon>Delete Product
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center;">Tidak ada data produk</td>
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

                <!-- Form Tambah Produk -->
                <div class="add-produk-wrapper">
                    <div class="add-produk-wrapper-title">
                        <h2>Form Tambah Data Produk</h2>
                    </div>
                    <form id="formAddProduk" class="form-add-produk" enctype="multipart/form-data">
                        <div class="add-input-form">
                            <label for="nama-produk">Nama Produk</label>
                            <input type="text" id="nama-produk" name="nama_produk"
                                placeholder="Masukan Nama Produk Disini . . ." required />
                        </div>
                        <div class="add-input-form">
                            <label for="video-produk">Video</label>
                            <input type="file" id="video-produk" name="video_produk"
                                accept="video/mp4,video/webm,video/ogg" required />
                        </div>
                        <div class="button-add">
                            <button type="submit">Konfirmasi Data Produk</button>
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

    <!-- SCRIPT FOR THIS PAGE -->
    <script>
        // Form Tambah Produk
        document.getElementById('formAddProduk').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi Nama Produk
            const namaProduk = document.getElementById('nama-produk').value.trim();
            if (namaProduk === '') {
                alert('Nama produk tidak boleh kosong!');
                return;
            }

            // Validasi File Video
            const videoInput = document.getElementById('video-produk');
            const videoFile = videoInput.files[0];

            if (!videoFile) {
                alert('Video produk harus diisi!');
                return;
            }

            // Validasi tipe file video
            const allowedTypes = ['video/mp4', 'video/webm', 'video/ogg'];
            if (!allowedTypes.includes(videoFile.type)) {
                alert('File harus berupa video (MP4, WebM, atau OGG)!');
                return;
            }

            // Validasi ukuran file (max 50MB)
            if (videoFile.size > 50 * 1024 * 1024) {
                alert('File video terlalu besar! Maksimal 50MB.');
                return;
            }

            // Konfirmasi
            if (confirm('Apakah Anda yakin ingin menambah produk ini?')) {
                const formData = new FormData(this);

                fetch('add-produk.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            document.getElementById('formAddProduk').reset();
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

        // Function Delete Produk
        function deleteProduct(id) {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                fetch('delete-produk.php', {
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

        function searchProducts() {
            const searchTerm = document.getElementById('searchProduk').value.trim();
            const tableBody = document.getElementById('produkTableBody');

            // Jika search kosong, reload halaman untuk tampilkan semua data
            if (searchTerm === '') {
                window.location.reload();
                return;
            }

            // Show loading
            tableBody.innerHTML = '<tr><td colspan="4" style="text-align: center;">Mencari...</td></tr>';

            // AJAX request
            fetch('search-produk.php?search=' + encodeURIComponent(searchTerm))
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.products.length > 0) {
                            let html = '';
                            let counter = 1;

                            data.products.forEach(product => {
                                html += `
                            <tr>
                                <td>${counter++}</td>
                                <td>${escapeHtml(product.nama_produk)}</td>
                                <td>
                                    <div class="video-container">
                                        <video class="video-player">
                                            <source src="${escapeHtml(product.video_produk)}" type="video/mp4" />
                                        </video>
                                        <div class="play-button">▶</div>
                                    </div>
                                </td>
                                <td class="delete-button">
                                    <button class="produk-admin-button" onclick="deleteProduct(${product.id_allproduk})">
                                        <ion-icon name="trash-outline"></ion-icon>Delete Product
                                    </button>
                                </td>
                            </tr>
                        `;
                            });

                            tableBody.innerHTML = html;
                        } else {
                            tableBody.innerHTML =
                                '<tr><td colspan="4" style="text-align: center;">Tidak ada data produk yang ditemukan</td></tr>';
                        }
                    } else {
                        tableBody.innerHTML = '<tr><td colspan="4" style="text-align: center;">Error: ' + data.message +
                            '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    tableBody.innerHTML =
                        '<tr><td colspan="4" style="text-align: center;">Terjadi kesalahan saat mencari</td></tr>';
                });
        }

        // Function untuk escape HTML
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) {
                return map[m];
            });
        }

        // Debounce function untuk optimize search
        let searchTimeout;

        function debounceSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(searchProducts, 300);
        }

        // Attach event listener untuk real-time search
        document.getElementById('searchProduk').addEventListener('input', debounceSearch);
    </script>
    <!-- SCRIPT FOR THIS PAGE -->
    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>
    <script>
        document.querySelectorAll(".video-container").forEach((container) => {
            const video = container.querySelector("video");
            const playButton = container.querySelector(".play-button");

            playButton.addEventListener("click", function() {
                if (video.paused) {
                    video.play();
                    playButton.style.display = "none";
                } else {
                    video.pause();
                    playButton.style.display = "flex";
                }
            });

            video.addEventListener("click", function() {
                if (video.paused) {
                    video.play();
                    playButton.style.display = "none";
                } else {
                    video.pause();
                    playButton.style.display = "flex";
                }
            });

            video.addEventListener("ended", function() {
                playButton.style.display = "flex";
            });
        });
    </script>
</body>

</html>