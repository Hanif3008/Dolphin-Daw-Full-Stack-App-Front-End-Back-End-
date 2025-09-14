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
    <link rel="stylesheet" href="./css/admin-dealer.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Admin Dealer Page</title>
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
            <!-- DB CONNECTION DEALER -->
            <?php
            include 'db_connection.php';

            // Pagination settings
            $limit = 10;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($page - 1) * $limit;

            // Hitung total data
            $total_query = "SELECT COUNT(*) as total FROM tb_datadealer";
            $total_result = $conn->query($total_query);
            $total_data = $total_result->fetch_assoc()['total'];
            $total_pages = ceil($total_data / $limit);

            // Ambil data dengan pagination
            $sql = "SELECT * FROM tb_datadealer ORDER BY id_datadealer DESC LIMIT $limit OFFSET $offset";
            $result = $conn->query($sql);

            // Daftar kota besar di Indonesia
            $kotaOptions = [
                'Jakarta',
                'Surabaya',
                'Bandung',
                'Medan',
                'Semarang',
                'Makassar',
                'Palembang',
                'Depok',
                'Tangerang',
                'Bekasi',
                'Bandar Lampung',
                'Bogor',
                'Pekanbaru',
                'Padang',
                'Malang',
                'Samarinda',
                'Denpasar',
                'Balikpapan',
                'Yogyakarta',
                'Pontianak',
                'Banjarmasin',
                'Manado',
                'Jambi',
                'Cimahi',
                'Mataram',
                'Kupang',
                'Palu',
                'Bengkulu',
                'Sukabumi',
                'Tasikmalaya',
                'Pekalongan',
                'Cirebon',
                'Banda Aceh',
                'Kediri',
                'Serang',
                'Probolinggo',
                'Cilegon',
                'Lhokseumawe',
                'Tegal',
                'Salatiga'
            ];

            $conn->close();
            ?>
            <!-- DB CONNECTION DEALER -->
            <div class="admin-home-edit">
                <div class="admin-home-page-title">
                    <h3 class="home-page-target">Dealer Admin Edit</h3>
                </div>

                <div class="all-produk-wrapper">
                    <!-- Search Bar -->
                    <div class="search-bar" style="margin-bottom: 20px;">
                        <input type="text" id="searchDealer" placeholder="Cari berdasarkan nama atau kota dealer..."
                            style="padding: 10px; width: 100%; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;"
                            onkeyup="debounceSearch()">
                        <button onclick="searchDealers()"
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
                                    <th>Alamat</th>
                                    <th>Kota</th>
                                    <th>Kontak</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="dealerTableBody">
                                <?php if ($result->num_rows > 0): ?>
                                    <?php $counter = $offset + 1; ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $counter++; ?></td>
                                            <td><?php echo htmlspecialchars($row['nama_dealer']); ?></td>
                                            <td><?php echo htmlspecialchars($row['alamat_dealer']); ?></td>
                                            <td><?php echo htmlspecialchars($row['kota_dealer']); ?></td>
                                            <td><?php echo htmlspecialchars($row['kontak_dealer']); ?></td>
                                            <td>
                                                <button type="button"
                                                    onclick="deleteDealer(<?php echo $row['id_datadealer']; ?>)">
                                                    <ion-icon name="trash-outline"></ion-icon>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center;">Tidak ada data dealer</td>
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

                <!-- Form Tambah Dealer -->
                <div class="add-produk-wrapper">
                    <div class="add-produk-wrapper-title">
                        <h2>Form Tambah Data Dealer</h2>
                    </div>
                    <form id="formAddDealer" class="form-add-produk">
                        <div class="add-input-form">
                            <label for="nama_dealer">Nama Dealer</label>
                            <input type="text" id="nama_dealer" name="nama_dealer"
                                placeholder="Masukan Nama Dealer Disini . . ." required />
                        </div>
                        <div class="add-input-form">
                            <label for="alamat_dealer">Alamat Dealer</label>
                            <input type="text" id="alamat_dealer" name="alamat_dealer"
                                placeholder="Masukan Alamat Dealer Disini . . ." required />
                        </div>
                        <div class="add-input-form">
                            <label for="kota_dealer">Kota Dealer</label>
                            <select id="kota_dealer" name="kota_dealer" required onchange="toggleCustomKota()"
                                style="padding: 10px; width: 100%; border: 1px solid #ddd; border-radius: 5px;">
                                <option value="">Pilih Kota...</option>
                                <?php foreach ($kotaOptions as $kota): ?>
                                    <option value="<?php echo htmlspecialchars($kota); ?>"><?php echo $kota; ?></option>
                                <?php endforeach; ?>
                                <option value="other">Lainnya (isi manual)</option>
                            </select>
                            <input type="text" id="custom_kota" name="custom_kota"
                                placeholder="Masukan Nama Kota Lainnya..."
                                style="display: none; margin-top: 5px; padding: 10px; width: 100%; border: 1px solid #ddd; border-radius: 5px;" />
                        </div>
                        <div class="add-input-form">
                            <label for="kontak_dealer">Kontak Dealer</label>
                            <input type="text" id="kontak_dealer" name="kontak_dealer"
                                placeholder="Masukan Kontak Dealer Disini . . ." required />
                        </div>
                        <div class="button-add">
                            <button type="submit">Konfirmasi Data Dealer</button>
                        </div>
                    </form>
                </div>
            </div>
            <br />
            <br />
            <br />
            <!-- DB CONNECTION LANDING PAGE -->
            <?php
            include 'db_connection.php';

            // Ambil data paragraf dari tb_landingproduk
            $sql = "SELECT * FROM tb_landingproduk LIMIT 1";
            $result = $conn->query($sql);
            $landing_data = $result->num_rows > 0 ? $result->fetch_assoc() : [];
            $conn->close();
            ?>
            <!-- DB CONNECTION LANDING PAGE -->
            <div class="admin-home-page-content">
                <div class="admin-home-page-left">
                    <img src="./images/dealer-admin.PNG" alt="" />
                </div>
                <div class="admin-home-page-right">
                    <div class="admin-home-page-formedit">
                        <div class="form-edit-title">
                            <h4>Edit Paragraf Sesuai Gambar Disamping</h4>
                        </div>
                        <form id="formEditLandingProduk" class="form-edit-home">
                            <div class="text-area-edit">
                                <textarea id="paragraf_landingproduk" name="paragraf_landingproduk"
                                    placeholder="Masukan Paragraf . . ."><?php echo isset($landing_data['paragraf_landingproduk']) ? htmlspecialchars($landing_data['paragraf_landingproduk']) : ''; ?></textarea>
                            </div>
                            <button type="submit">Konfirmasi Edit Data</button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- DB CONNECTION MITRA KAMI -->
            <?php
            include 'db_connection.php';

            // Ambil data paragraf dari tb_mitrakami
            $sql = "SELECT * FROM tb_mitrakami LIMIT 1";
            $result = $conn->query($sql);
            $mitra_data = $result->num_rows > 0 ? $result->fetch_assoc() : [];
            $conn->close();
            ?>
            <!-- DB CONNECTION MITRA KAMI -->
            <div class="admin-home-page-content">
                <div class="admin-home-page-left">
                    <img src="./images/mitra-kami.PNG" alt="" />
                </div>
                <div class="admin-home-page-right">
                    <div class="admin-home-page-formedit">
                        <div class="form-edit-title">
                            <h4>Edit Paragraf Mitra Kami</h4>
                        </div>
                        <form id="formEditMitraKami" class="form-edit-home">
                            <div class="text-area-edit">
                                <textarea id="paragraf_mitrakami" name="paragraf_mitrakami"
                                    placeholder="Masukan Paragraf . . ."><?php echo isset($mitra_data['paragraf_mitrakami']) ? htmlspecialchars($mitra_data['paragraf_mitrakami']) : ''; ?></textarea>
                            </div>
                            <button type="submit">Konfirmasi Edit Data</button>
                        </form>
                    </div>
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

    <!-- SCRIPT FOR MITRA KAMI -->

    <script>
        document.getElementById('formEditMitraKami').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi paragraf
            const paragraf = document.getElementById('paragraf_mitrakami').value.trim();
            if (paragraf === '') {
                alert('Paragraf tidak boleh kosong!');
                return;
            }

            const wordCount = paragraf.split(/\s+/).filter(word => word.length > 0).length;
            if (wordCount <= 10) {
                alert('Paragraf harus lebih dari 10 kata!');
                return;
            }

            // Konfirmasi perubahan
            if (confirm('Apakah Anda yakin ingin mengubah paragraf mitra kami ini?')) {
                // Kirim data via AJAX
                const formData = new FormData(this);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'update-mitrakami.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status === 200) {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                if (response.success) {
                                    alert('✅ ' + response.message);
                                } else {
                                    alert('❌ ' + response.message);
                                }
                            } catch (e) {
                                alert('❌ Error parsing server response');
                            }
                        } else {
                            alert('❌ Terjadi kesalahan pada server.');
                        }
                    }
                };

                // Convert FormData to URL-encoded string
                const data = new URLSearchParams(formData).toString();
                xhr.send(data);
            }
        });
    </script>

    <!-- SCRIPT FOR MITRA KAMI -->


    <!-- SCRIPT FOR LANDING PAGE -->

    <script>
        document.getElementById('formEditLandingProduk').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi paragraf
            const paragraf = document.getElementById('paragraf_landingproduk').value.trim();
            if (paragraf === '') {
                alert('Paragraf tidak boleh kosong!');
                return;
            }

            const wordCount = paragraf.split(/\s+/).filter(word => word.length > 0).length;
            if (wordCount <= 10) {
                alert('Paragraf harus lebih dari 10 kata!');
                return;
            }

            // Konfirmasi perubahan
            if (confirm('Apakah Anda yakin ingin mengubah paragraf landing produk ini?')) {
                // Kirim data via AJAX
                const formData = new FormData(this);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'update-landingproduk.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status === 200) {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                if (response.success) {
                                    alert('✅ ' + response.message);
                                } else {
                                    alert('❌ ' + response.message);
                                }
                            } catch (e) {
                                alert('❌ Error parsing server response');
                            }
                        } else {
                            alert('❌ Terjadi kesalahan pada server.');
                        }
                    }
                };

                // Convert FormData to URL-encoded string
                const data = new URLSearchParams(formData).toString();
                xhr.send(data);
            }
        });
    </script>



    <!-- SCRIPT FOR LANDING PAGE -->

    <!-- SCRIPT FOR DEALER -->

    <script>
        // Function untuk toggle custom kota input
        function toggleCustomKota() {
            const kotaSelect = document.getElementById('kota_dealer');
            const customKotaInput = document.getElementById('custom_kota');

            if (kotaSelect.value === 'other') {
                customKotaInput.style.display = 'block';
                customKotaInput.required = true;
            } else {
                customKotaInput.style.display = 'none';
                customKotaInput.required = false;
                customKotaInput.value = '';
            }
        }

        // Form Tambah Dealer
        document.getElementById('formAddDealer').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi semua field
            const fields = [
                'nama_dealer', 'alamat_dealer', 'kontak_dealer'
            ];

            for (const field of fields) {
                const input = document.getElementById(field);
                if (input.value.trim() === '') {
                    alert(field.replace('_', ' ') + ' tidak boleh kosong!');
                    input.focus();
                    return;
                }
            }

            // Validasi kota
            const kotaSelect = document.getElementById('kota_dealer');
            const customKotaInput = document.getElementById('custom_kota');
            let kotaValue = kotaSelect.value;

            if (kotaValue === '') {
                alert('Kota dealer harus dipilih!');
                kotaSelect.focus();
                return;
            }

            if (kotaValue === 'other') {
                if (customKotaInput.value.trim() === '') {
                    alert('Nama kota harus diisi!');
                    customKotaInput.focus();
                    return;
                }
                kotaValue = customKotaInput.value.trim();
            }

            // Konfirmasi
            if (confirm('Apakah Anda yakin ingin menambah dealer ini?')) {
                const formData = new FormData();
                formData.append('nama_dealer', document.getElementById('nama_dealer').value.trim());
                formData.append('alamat_dealer', document.getElementById('alamat_dealer').value.trim());
                formData.append('kota_dealer', kotaValue);
                formData.append('kontak_dealer', document.getElementById('kontak_dealer').value.trim());

                fetch('add-dealer.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            document.getElementById('formAddDealer').reset();
                            document.getElementById('custom_kota').style.display = 'none';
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

        // Function Delete Dealer
        function deleteDealer(id) {
            if (confirm('Apakah Anda yakin ingin menghapus dealer ini?')) {
                fetch('delete-dealer.php', {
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

        // Modifikasi bagian AJAX response untuk menambahkan highlight
        function searchDealers() {
            const searchTerm = document.getElementById('searchDealer').value.trim();
            const tableBody = document.getElementById('dealerTableBody');
            const pagination = document.querySelector('.all-produk-pagination');

            // Jika search kosong, reload halaman untuk tampilkan semua data
            if (searchTerm === '') {
                window.location.reload();
                return;
            }

            // Show loading
            tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Mencari...</td></tr>';

            // Sembunyikan pagination saat search
            if (pagination) {
                pagination.style.display = 'none';
            }

            // AJAX request
            fetch('search-dealer.php?search=' + encodeURIComponent(searchTerm))
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.dealers.length > 0) {
                            let html = '';
                            let counter = 1;

                            data.dealers.forEach(dealer => {
                                html += `
                            <tr>
                                <td>${counter++}</td>
                                <td>${highlightText(escapeHtml(dealer.nama_dealer), searchTerm)}</td>
                                <td>${escapeHtml(dealer.alamat_dealer)}</td>
                                <td>${highlightText(escapeHtml(dealer.kota_dealer), searchTerm)}</td>
                                <td>${escapeHtml(dealer.kontak_dealer)}</td>
                                <td>
                                    <button type="button" onclick="deleteDealer(${dealer.id_datadealer})">
                                        <ion-icon name="trash-outline"></ion-icon>
                                    </button>
                                </td>
                            </tr>
                        `;
                            });

                            tableBody.innerHTML = html;
                        } else {
                            tableBody.innerHTML =
                                '<tr><td colspan="6" style="text-align: center;">Tidak ada data dealer yang ditemukan</td></tr>';
                        }
                    } else {
                        tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Error: ' + data.message +
                            '</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    tableBody.innerHTML =
                        '<tr><td colspan="6" style="text-align: center;">Terjadi kesalahan saat mencari</td></tr>';
                });
        }

        // Function untuk highlight text
        function highlightText(text, searchTerm) {
            if (!searchTerm || text.toLowerCase().indexOf(searchTerm.toLowerCase()) === -1) {
                return text;
            }

            const regex = new RegExp(`(${searchTerm})`, 'gi');
            return text.replace(regex, '<span class="highlight">$1</span>');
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
            searchTimeout = setTimeout(searchDealers, 300);
        }

        // Attach event listener untuk real-time search
        document.getElementById('searchDealer').addEventListener('input', debounceSearch);

        // Function untuk handle ketika user menekan Enter di search bar
        document.getElementById('searchDealer').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchDealers();
            }
        });
    </script>


    <!-- SCRIPT FOR DEALER -->




    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>
</body>

</html>