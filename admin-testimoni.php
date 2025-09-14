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
    <title>Admin Testimoni Page</title>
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
    <?php
    include 'db_connection.php';

    // Pagination settings
    $limit = 9;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Hitung total data
    $total_query = "SELECT COUNT(*) as total FROM tb_testimoni";
    $total_result = $conn->query($total_query);
    $total_data = $total_result->fetch_assoc()['total'];
    $total_pages = ceil($total_data / $limit);

    // Ambil data dengan pagination
    $sql = "SELECT * FROM tb_testimoni ORDER BY id_testimoni DESC LIMIT $limit OFFSET $offset";
    $result = $conn->query($sql);

    $conn->close();
    ?>

    <!-- Hero Admin Page -->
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
        <div class="admin-home-edit">
            <div class="admin-home-page-title">
                <h3 class="home-page-target">Testimoni Page Edit</h3>
            </div>
            <div class="all-produk-wrapper">
                <!-- Search Bar -->
                <div class="search-bar" style="margin-bottom: 20px;">
                    <input type="text" id="searchTestimoni" placeholder="Cari berdasarkan nama client..."
                        style="padding: 10px; width: 100%; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;"
                        onkeyup="debounceSearchTestimoni()">
                    <button onclick="searchTestimonis()"
                        style="padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">
                        Cari
                    </button>
                </div>

                <div class="all-produk-items" id="admin-dealer">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Produk</th>
                                <th>Rating / Bintang</th>
                                <th>Komentar</th>
                                <th>Foto Produk</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="testimoniTableBody">
                            <?php if ($result->num_rows > 0): ?>
                                <?php $counter = $offset + 1; ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_testimoni']); ?></td>
                                        <td><?php echo htmlspecialchars($row['produk_testimoni']); ?></td>
                                        <td>
                                            <?php
                                            $rating = (int)$row['rating_testimoni'];
                                            for ($i = 1; $i <= 5; $i++):
                                                if ($i <= $rating):
                                                    echo '★'; // Bintang penuh
                                                else:
                                                    echo '☆'; // Bintang kosong
                                                endif;
                                            endfor;
                                            ?> (<?php echo $rating; ?>)
                                        </td>
                                        <td><?php echo htmlspecialchars($row['komentar_testimoni']); ?></td>
                                        <td class="img-testimoni">
                                            <?php if (!empty($row['foto_testimoni'])): ?>
                                                <img src="<?php echo htmlspecialchars($row['foto_testimoni']); ?>" alt="Foto Produk"
                                                    style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" />
                                            <?php else: ?>
                                                <span style="color: #999;">No Image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button class="btn-delete" type="button"
                                                onclick="deleteTestimoni(<?php echo $row['id_testimoni']; ?>)">
                                                <ion-icon name="trash-outline"></ion-icon> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center;">Tidak ada data testimoni</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="all-produk-pagination" id="testimoniPagination">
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

            <!-- Form Tambah Testimoni -->
            <div class="add-produk-wrapper">
                <div class="add-produk-wrapper-title">
                    <h2>Form Tambah Data Testimoni</h2>
                </div>
                <form id="formAddTestimoni" class="form-add-produk" enctype="multipart/form-data">
                    <div class="add-input-form">
                        <label for="nama_testimoni">Nama Client</label>
                        <input type="text" id="nama_testimoni" name="nama_testimoni"
                            placeholder="Masukan Nama Client . . ." required />
                    </div>
                    <div class="add-input-form">
                        <label for="produk_testimoni">Nama Produk</label>
                        <input type="text" id="produk_testimoni" name="produk_testimoni"
                            placeholder="Masukan Produk . . ." required />
                    </div>
                    <div class="add-input-form">
                        <label for="rating_testimoni">Rating / Bintang (1-5)</label>
                        <input type="number" id="rating_testimoni" name="rating_testimoni" min="1" max="5"
                            placeholder="Masukan Rating 1-5 . . ." required />
                    </div>
                    <div class="add-input-form">
                        <label for="komentar_testimoni">Komentar</label>
                        <textarea id="komentar_testimoni" name="komentar_testimoni"
                            placeholder="Masukan Komentar Disini . . ." required></textarea>
                    </div>
                    <div class="add-input-form">
                        <label for="foto_testimoni">Foto Produk</label>
                        <input type="file" id="foto_testimoni" name="foto_testimoni" accept="image/*" />
                    </div>
                    <div class="button-add">
                        <button type="submit">Konfirmasi Data Testimoni</button>
                    </div>
                </form>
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
        // Form Tambah Testimoni
        document.getElementById('formAddTestimoni').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi Nama
            const nama = document.getElementById('nama_testimoni').value.trim();
            if (nama === '') {
                alert('Nama client tidak boleh kosong!');
                return;
            }

            const namaWordCount = nama.split(/\s+/).filter(word => word.length > 0).length;
            if (namaWordCount > 30) {
                alert('Nama client tidak boleh lebih dari 30 kata!');
                return;
            }

            // Validasi Produk
            const produk = document.getElementById('produk_testimoni').value.trim();
            if (produk === '') {
                alert('Nama produk tidak boleh kosong!');
                return;
            }

            // Validasi Rating
            const rating = parseInt(document.getElementById('rating_testimoni').value);
            if (isNaN(rating) || rating < 1 || rating > 5) {
                alert('Rating harus berupa angka antara 1-5!');
                return;
            }

            // Validasi Komentar
            const komentar = document.getElementById('komentar_testimoni').value.trim();
            if (komentar === '') {
                alert('Komentar tidak boleh kosong!');
                return;
            }

            // Validasi File (jika ada)
            const fotoInput = document.getElementById('foto_testimoni');
            const fotoFile = fotoInput.files[0];

            if (fotoFile) {
                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!allowedTypes.includes(fotoFile.type)) {
                    alert('File harus berupa gambar (JPG, PNG, GIF, WebP)!');
                    return;
                }

                // Validasi ukuran file (max 2MB)
                if (fotoFile.size > 2 * 1024 * 1024) {
                    alert('File gambar terlalu besar! Maksimal 2MB.');
                    return;
                }
            }

            // Konfirmasi
            if (confirm('Apakah Anda yakin ingin menambah testimoni ini?')) {
                const formData = new FormData(this);

                fetch('add-testimoni.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            document.getElementById('formAddTestimoni').reset();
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

        // Function Delete Testimoni
        function deleteTestimoni(id) {
            if (confirm('Apakah Anda yakin ingin menghapus testimoni ini?')) {
                fetch('delete-testimoni.php', {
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

        function searchTestimonis() {
            const searchTerm = document.getElementById('searchTestimoni').value.trim();
            const tableBody = document.getElementById('testimoniTableBody');
            const pagination = document.getElementById('testimoniPagination');

            // Jika search kosong, reload halaman untuk tampilkan semua data
            if (searchTerm === '') {
                window.location.reload();
                return;
            }

            // Show loading
            tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Mencari...</td></tr>';

            // Sembunyikan pagination saat search
            if (pagination) {
                pagination.style.display = 'none';
            }

            // AJAX request
            fetch('search-testimoni.php?search=' + encodeURIComponent(searchTerm))
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.testimonis.length > 0) {
                            let html = '';
                            let counter = 1;

                            data.testimonis.forEach(testimoni => {
                                html += `
                            <tr>
                                <td>${counter++}</td>
                                <td>${escapeHtml(testimoni.nama_testimoni)}</td>
                                <td>${escapeHtml(testimoni.produk_testimoni)}</td>
                                <td>
                                    ${getRatingStars(testimoni.rating_testimoni)} (${testimoni.rating_testimoni})
                                </td>
                                <td>${escapeHtml(testimoni.komentar_testimoni)}</td>
                                <td class="img-testimoni">
                                    ${testimoni.foto_testimoni ? 
                                        `<img src="${escapeHtml(testimoni.foto_testimoni)}" alt="Foto Produk" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" />` : 
                                        `<span style="color: #999;">No Image</span>`
                                    }
                                </td>
                                <td>
                                    <button type="button" onclick="deleteTestimoni(${testimoni.id_testimoni})">
                                        <ion-icon name="trash-outline"></ion-icon>
                                    </button>
                                </td>
                            </tr>
                        `;
                            });

                            tableBody.innerHTML = html;
                        } else {
                            tableBody.innerHTML =
                                '<tr><td colspan="7" style="text-align: center;">Tidak ada data testimoni yang ditemukan</td></tr>';
                        }
                    } else {
                        tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Error: ' + data.message +
                            '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    tableBody.innerHTML =
                        '<tr><td colspan="7" style="text-align: center;">Terjadi kesalahan saat mencari</td></tr>';
                });
        }

        // Function untuk generate rating stars
        function getRatingStars(rating) {
            let stars = '';
            const numericRating = parseInt(rating);
            for (let i = 1; i <= 5; i++) {
                stars += i <= numericRating ? '★' : '☆';
            }
            return stars;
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

        function debounceSearchTestimoni() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(searchTestimonis, 300);
        }

        // Attach event listener untuk real-time search
        document.getElementById('searchTestimoni').addEventListener('input', debounceSearchTestimoni);

        // Event listener untuk icon search (jika ada)
        const searchButton = document.querySelector('.search-bar button');
        if (searchButton) {
            searchButton.addEventListener('click', searchTestimonis);
        }

        // Event listener untuk tekan Enter di search bar
        document.getElementById('searchTestimoni').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchTestimonis();
            }
        });
    </script>


    <!-- SCRIPT FOR THIS PAGE -->
    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>

    <style>
        .btn-delete {
            display: flex;
            justify-content: center;
            align-items: center;
            color: red;
        }

        .btn-delete ion-icon {
            margin-right: 5px;
        }

        #rating_testimoni {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 8px;
            /* border: 1px solid #eee; */
        }

        #searchTestimoni {
            background: #f1f1f1;
            padding: 12px;
            width: 100%;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        #searchTestimoni:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .search-bar button {
            padding: 12px 20px;
            background: #1b262c;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        .search-bar button:hover {
            background: #f1f1f1;
            color: #1b262c;
        }

        /* Highlight untuk search results */
        .highlight {
            background-color: yellow;
            font-weight: bold;
            padding: 2px 0;
            border-radius: 3px;
        }
    </style>
</body>

</html>