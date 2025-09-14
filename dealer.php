<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/dealer.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Dealer</title>
</head>

<body>
    <!-- Navigation Bar -->
    <header class="navigation-bar" id="navbar-page-rest">
        <div class="navbar-left">
            <a href="index.php"><img src="./images/Logo-Dolphin-Sound-PNG-Samping.png" alt="" /></a>
        </div>
        <div class="navbar-right">
            <ul>
                <li><a href="produk.php" class="main-menu">Produk</a></li>
                <li><a href="dealer.php" class="main-menu">Dealer</a></li>
                <li><a href="artikel.php" class="main-menu">Artikel</a></li>
                <li><a href="tentangkami.php" class="main-menu">Tentang Kami</a></li>
                <button class="hamburger-menu">
                    <ion-icon name="menu-outline"></ion-icon>
                </button>
            </ul>
        </div>
        <div class="overlay"></div>
        <div class="hamburger-items">
            <div class="hamburger-item-title">
                <div class="user-profile">
                    <a href="index.php"><img src="./images/Logo-Dolphin-Sound-PNG-Samping.png" alt="" /></a>
                </div>
            </div>
            <div class="hamburger-item">
                <ul>
                    <li style="--item-index: 0"><a href="produk.php">Produk</a></li>
                    <li style="--item-index: 1"><a href="dealer.php">Dealer</a></li>
                    <li style="--item-index: 2"><a href="artikel.php">Artikel</a></li>
                    <li style="--item-index: 3"><a href="tentangkami.php">Tentang Kami</a></li>
                </ul>
            </div>
            <div class="close-hamburger">
                <button class="close-btn">Tutup Menu</button>
            </div>
        </div>
    </header>
    <!-- Navigation Bar -->
    <!-- Hero Page -->
    <!-- DB CONNECTION LANDING DEALER -->
    <?php
    include 'db_connection.php';

    // Ambil data paragraf dari tb_landingproduk
    $sql = "SELECT paragraf_landingproduk FROM tb_landingproduk LIMIT 1";
    $result = $conn->query($sql);

    // Default value
    $default_paragraf = "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Nisi sint provident omnis eveniet laboriosam ut eaque maxime odio voluptatem quibusdam. Lorem ipsum dolor sit amet consectetur, adipisicing elit. Commodi, et. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ut earum quasi ullam blanditiis fugiat. Amet, quibusdam nam. Quidem, numquam tempore?";

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $paragraf_landingproduk = !empty($row['paragraf_landingproduk']) ? $row['paragraf_landingproduk'] : $default_paragraf;
    } else {
        $paragraf_landingproduk = $default_paragraf;
    }

    $conn->close();
    ?>


    <!-- DB CONNECTION LANDING DEALER -->
    <div class="hero-page" id="hero-page-rest" data-aos="fade-up">
        <div class="main-dealer">
            <div class="main-dealer-title">
                <h1>Temukan Dealer <br />Produk Dolphin Sound</h1>
            </div>
            <div class="main-dealer-detail">
                <p><?php echo htmlspecialchars($paragraf_landingproduk); ?></p>
            </div>
        </div>
    </div>
    <!-- Hero Page -->
    <!-- Dealer Page -->
    <div class="hero-pages" id="dealer-page">
        <!-- DB CONNECTION DEALER -->
        <?php
        include 'db_connection.php';

        // Ambil semua kota unik untuk filter
        $kota_query = "SELECT DISTINCT kota_dealer FROM tb_datadealer ORDER BY kota_dealer";
        $kota_result = $conn->query($kota_query);
        $kota_options = [];

        if ($kota_result->num_rows > 0) {
            while ($row = $kota_result->fetch_assoc()) {
                $kota_options[] = $row['kota_dealer'];
            }
        }

        $conn->close();
        ?>
        <!-- DB CONNECTION DEALER -->
        <div class="dealer-content" data-aos="fade-up">
            <div class="dealer-title">
                <h1>Dealer Kami</h1>
            </div>
            <div class="dealer-filters-container">
                <div class="dealer-filter">
                    <div class="filter-title">
                        <h4>Filter Dengan Kota</h4>
                    </div>
                    <div class="filter-city">
                        <select id="city-filter">
                            <option value="">Semua Kota</option>
                            <?php foreach ($kota_options as $kota): ?>
                            <option value="<?php echo htmlspecialchars($kota); ?>">
                                <?php echo htmlspecialchars($kota); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="dealer-searchbar">
                <input type="text" id="dealer-search" placeholder="Cari Dealer . . ." />
                <ion-icon name="search-outline"></ion-icon>
            </div>
            <div class="all-dealer-list" id="dealer-list">
                <!-- Data dealer akan dimuat via AJAX -->
                <div style="text-align: center; padding: 40px; color: #666;">
                    <h3>Memuat data dealer...</h3>
                </div>
            </div>

            <!-- Pagination Container -->
            <div class="dealer-pagination" id="dealer-pagination" style="display: none;">
                <!-- Pagination akan dimuat via AJAX -->
            </div>
        </div>
    </div>
    <!-- Dealer Page -->
    <!-- Mitra -->
    <div class="hero-page" id="mitrakami">
        <?php
        include 'db_connection.php';

        // Ambil data paragraf dari tb_mitrakami
        $sql = "SELECT paragraf_mitrakami FROM tb_mitrakami LIMIT 1";
        $result = $conn->query($sql);

        // Default value
        $default_paragraf = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Minus incidunt aliquid officiis, eum vitae unde, ipsam nostrum exercitationem, error similique architecto illum repudiandae quidem doloremque blanditiis eligendi id eaque possimus!";

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $paragraf_mitrakami = !empty($row['paragraf_mitrakami']) ? $row['paragraf_mitrakami'] : $default_paragraf;
        } else {
            $paragraf_mitrakami = $default_paragraf;
        }

        $conn->close();
        ?>

        <div class="mitrakami">
            <div class="mitrakami-left">
                <div class="mitrakami-items" data-aos="fade-right">
                    <h1>Ingin Menjadi Mitra Kami?</h1>
                    <p><?php echo htmlspecialchars($paragraf_mitrakami); ?></p>
                    <div class="mitrakami-button">
                        <a href="#">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="mitrakami-right" data-aos="fade-left">
                <img src="images/jabat.jpg" alt="" />
            </div>
            <div class="mitrakami-hidden" data-aos="fade-up">
                <img src="images/jabat.jpg" alt="" />
            </div>
        </div>
    </div>
    <!-- Mitra -->
    <!-- Footer -->
    <!-- DB_CONNECTION_FOOTER -->
    <?php
    include 'db_connection.php';

    // Ambil data dari tb_footer
    $sql = "SELECT * FROM tb_footer LIMIT 1";
    $result = $conn->query($sql);

    // Default values
    $footer_data = [
        'footer_paragraf' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem illo a eius cupiditate unde modi earum nesciunt libero repudiandae. Quidem.',
        'footer_facebook' => '#',
        'footer_instagram' => '#',
        'footer_tiktok' => '#',
        'footer_youtube' => '#',
        'footer_twitter' => '#',
        'footer_itemproduk1' => 'item 1',
        'footer_itemproduk2' => 'item 2',
        'footer_itemproduk3' => 'item 3',
        'footer_itemproduk4' => 'item 4',
        'footer_itemdealer1' => 'item 1',
        'footer_itemdealer2' => 'item 2',
        'footer_itemdealer3' => 'item 3',
        'footer_itemdealer4' => 'item 4'
    ];

    if ($result->num_rows > 0) {
        $db_data = $result->fetch_assoc();
        // Gabungkan dengan default values, prioritaskan data dari database
        $footer_data = array_merge($footer_data, $db_data);
    }

    $conn->close();
    ?>
    <!-- DB_CONNECTION_FOOTER -->
    <footer class="footer">
        <div class="footer-left">
            <h1>Dolphin Daw</h1>
            <p><?php echo htmlspecialchars($footer_data['footer_paragraf']); ?></p>
            <a href="index.php">Learn More</a>
            <div class="social-media">
                <a href="<?php echo htmlspecialchars($footer_data['footer_facebook']); ?>">
                    <ion-icon name="logo-facebook"></ion-icon>
                </a>
                <a href="<?php echo htmlspecialchars($footer_data['footer_instagram']); ?>">
                    <ion-icon name="logo-instagram"></ion-icon>
                </a>
                <a href="<?php echo htmlspecialchars($footer_data['footer_tiktok']); ?>">
                    <ion-icon name="logo-tiktok"></ion-icon>
                </a>
                <a href="<?php echo htmlspecialchars($footer_data['footer_youtube']); ?>">
                    <ion-icon name="logo-youtube"></ion-icon>
                </a>
                <a href="<?php echo htmlspecialchars($footer_data['footer_twitter']); ?>">
                    <ion-icon name="logo-twitter"></ion-icon>
                </a>
            </div>
        </div>
        <div class="footer-right">
            <div class="footer-produk">
                <h3><a href="produk.php">Produk</a></h3>
                <ul>
                    <?php if (!empty($footer_data['footer_itemproduk1'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemproduk1']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($footer_data['footer_itemproduk2'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemproduk2']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($footer_data['footer_itemproduk3'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemproduk3']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($footer_data['footer_itemproduk4'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemproduk4']); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-dealer">
                <h3><a href="dealer.php">Dealer</a></h3>
                <ul>
                    <?php if (!empty($footer_data['footer_itemdealer1'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemdealer1']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($footer_data['footer_itemdealer2'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemdealer2']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($footer_data['footer_itemdealer3'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemdealer3']); ?></li>
                    <?php endif; ?>
                    <?php if (!empty($footer_data['footer_itemdealer4'])): ?>
                    <li><?php echo htmlspecialchars($footer_data['footer_itemdealer4']); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="footer-tentangkami">
                <h3><a href="tentangkami.php">Tentang Kami</a></h3>
            </div>
        </div>
    </footer>
    <!-- Footer -->
    <!-- copyright -->
    <div class="copyright-container">
        <div class="copyright-text">&copy; <span class="copyright-year">2025</span> dolphindaw. All rights reserved.
        </div>
    </div>
    <!-- copyright -->


    <!-- SCRIPT FOR ALL DEALER -->


    <script>
    let currentPage = 1;
    const limit = 9; // 9 data per halaman

    // Load data dealer saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        loadDealers();
    });

    // Function untuk load data dealer
    function loadDealers(page = 1) {
        currentPage = page;
        const cityFilter = document.getElementById('city-filter').value;
        const searchTerm = document.getElementById('dealer-search').value;
        const dealerList = document.getElementById('dealer-list');
        const paginationContainer = document.getElementById('dealer-pagination');

        // Show loading
        dealerList.innerHTML =
            '<div style="text-align: center; padding: 40px; color: #666;"><h3>Memuat data...</h3></div>';
        paginationContainer.style.display = 'none';

        // Build URL parameters
        let params = new URLSearchParams();
        if (cityFilter) params.append('city', cityFilter);
        if (searchTerm) params.append('search', searchTerm);
        params.append('page', page);
        params.append('limit', limit);

        fetch('get-dealers.php?' + params.toString())
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.dealers.length > 0) {
                        let html = '';

                        data.dealers.forEach(dealer => {
                            html += `
                            <div class="dealer-detail">
                                <h2>${escapeHtml(dealer.nama_dealer)}</h2>
                                <p>${escapeHtml(dealer.alamat_dealer)}</p>
                                <h3>${escapeHtml(dealer.kota_dealer)}</h3>
                                <h3>INDONESIA</h3>
                                <h3>Kontak: ${escapeHtml(dealer.kontak_dealer)}</h3>
                            </div>
                        `;
                        });

                        dealerList.innerHTML = html;

                        // Tampilkan pagination jika total halaman > 1
                        if (data.totalPages > 1) {
                            renderPagination(data.totalPages, page);
                            paginationContainer.style.display = 'block';
                        } else {
                            paginationContainer.style.display = 'none';
                        }
                    } else {
                        dealerList.innerHTML = `
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <h3>Tidak ada dealer yang ditemukan</h3>
                            <p>Coba gunakan filter atau kata kunci pencarian yang berbeda</p>
                        </div>
                    `;
                        paginationContainer.style.display = 'none';
                    }
                } else {
                    dealerList.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <h3>Error: ${data.message}</h3>
                    </div>
                `;
                    paginationContainer.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                dealerList.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #666;">
                    <h3>Terjadi kesalahan saat memuat data</h3>
                </div>
            `;
                paginationContainer.style.display = 'none';
            });
    }

    // Function untuk render pagination
    function renderPagination(totalPages, currentPage) {
        const paginationContainer = document.getElementById('dealer-pagination');
        let html = '';

        html += '<div class="pagination">';

        // Previous button
        if (currentPage > 1) {
            html +=
                `<a href="javascript:void(0)" onclick="loadDealers(${currentPage - 1})" class="pagination-item">« Prev</a>`;
        } else {
            html += '<span class="pagination-item disabled">« Prev</span>';
        }

        // Page numbers
        const maxVisiblePages = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }

        if (startPage > 1) {
            html += `<a href="javascript:void(0)" onclick="loadDealers(1)" class="pagination-item">1</a>`;
            if (startPage > 2) {
                html += '<span class="pagination-item">...</span>';
            }
        }

        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                html += `<span class="pagination-item active">${i}</span>`;
            } else {
                html += `<a href="javascript:void(0)" onclick="loadDealers(${i})" class="pagination-item">${i}</a>`;
            }
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                html += '<span class="pagination-item">...</span>';
            }
            html +=
                `<a href="javascript:void(0)" onclick="loadDealers(${totalPages})" class="pagination-item">${totalPages}</a>`;
        }

        // Next button
        if (currentPage < totalPages) {
            html +=
                `<a href="javascript:void(0)" onclick="loadDealers(${currentPage + 1})" class="pagination-item">Next »</a>`;
        } else {
            html += '<span class="pagination-item disabled">Next »</span>';
        }

        html += '</div>';

        paginationContainer.innerHTML = html;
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

    // Event listeners untuk filter dan search
    document.getElementById('city-filter').addEventListener('change', function() {
        loadDealers(1); // Reset ke page 1 saat filter berubah
    });

    document.getElementById('dealer-search').addEventListener('input', function() {
        debounceSearch();
    });

    // Debounce function untuk search
    let searchTimeout;

    function debounceSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => loadDealers(1), 300); // Reset ke page 1 saat search
    }

    // Event listener untuk icon search
    document.querySelector('.dealer-searchbar ion-icon').addEventListener('click', function() {
        loadDealers(1); // Reset ke page 1
    });

    // Event listener untuk tekan Enter di search bar
    document.getElementById('dealer-search').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            loadDealers(1); // Reset ke page 1
        }
    });
    </script>


    <!-- SCRIPT FOR ALL DEALER -->




    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>


    <style>
    .dealer-pagination {
        margin-top: 30px;
        text-align: center;
    }

    .pagination {
        display: inline-flex;
        gap: 5px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination-item {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        text-decoration: none;
        color: #333;
        background: #fff;
        transition: all 0.3s ease;
    }

    .pagination-item:hover {
        background: #0066cc;
        color: white;
        border-color: #0066cc;
    }

    .pagination-item.active {
        background: #0066cc;
        color: white;
        border-color: #0066cc;
    }

    .pagination-item.disabled {
        color: #999;
        cursor: not-allowed;
        background: #f9f9f9;
    }

    .pagination-item.disabled:hover {
        background: #f9f9f9;
        color: #999;
        border-color: #ddd;
    }
    </style>



</body>

</html>