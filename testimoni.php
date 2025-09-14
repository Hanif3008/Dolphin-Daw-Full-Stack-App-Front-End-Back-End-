<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/produk.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Testimoni</title>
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
    <?php
    include 'db_connection.php';

    // Pagination settings
    $limit = 6; // 6 testimoni per halaman (sesuai dengan layout grid 2x3)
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

    // Default images untuk fallback
    $default_images = [
        './images/package1.jpg',
        './images/package2.jpg',
        './images/package3.jpg'
    ];
    ?>

    <!-- Hero Page -->
    <div class="reviews" id="testimoni-container">
        <div class="review-title" data-aos="fade-up">
            <h1>
                Testimoni Seputar Produk <br />
                Dolphin Sound
            </h1>
            <p>Dengarkan pengalaman nyata dari pelanggan kami yang telah merasakan kualitas suara terbaik dari produk
                Dolphin Sound.</p>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="ulasan-items" data-aos="fade-up">
                <?php
                $counter = 0;
                while ($row = $result->fetch_assoc()):
                    $image_index = $counter % count($default_images);
                    $counter++;
                ?>
                    <div class="ulasan-item">
                        <div class="ulasan-item-img">
                            <?php if (!empty($row['foto_testimoni'])): ?>
                                <img src="<?php echo htmlspecialchars($row['foto_testimoni']); ?>"
                                    alt="<?php echo htmlspecialchars($row['nama_testimoni']); ?>" />
                            <?php else: ?>
                                <img src="<?php echo $default_images[$image_index]; ?>"
                                    alt="<?php echo htmlspecialchars($row['nama_testimoni']); ?>" />
                            <?php endif; ?>
                        </div>
                        <div class="ulasan-item-identity">
                            <div class="ulasan-item-name">
                                <h3 style="font-size: 14px;"><?php echo htmlspecialchars($row['nama_testimoni']); ?></h3>
                                <h4 style="font-size: 10px;">
                                    <?php
                                    $produk = htmlspecialchars($row['produk_testimoni']);
                                    $words = explode(" ", $produk);
                                    if (count($words) > 15) {
                                        $produk = implode(" ", array_slice($words, 0, 15)) . "...";
                                    }
                                    echo $produk;
                                    ?>
                                </h4>
                            </div>
                            <div class="ulasan-item-review">
                                <?php
                                $rating = (int)$row['rating_testimoni'];
                                for ($i = 1; $i <= 5; $i++):
                                    if ($i <= $rating):
                                        echo '<ion-icon name="star" style="color: #ffd700; style="font-size: 14px;" "></ion-icon>';
                                    else:
                                        echo '<ion-icon name="star-outline" style="color: #ccc; style="font-size: 14px;" "></ion-icon>';
                                    endif;
                                endfor;
                                ?>
                                <span style="margin-left: 5px; color: #666; font-size: 10px;">(<?php echo $rating; ?>/5)</span>
                            </div>
                        </div>
                        <div class="ulasan-item-detail">
                            <p style="font-size: 12px;">"<?php echo htmlspecialchars($row['komentar_testimoni']); ?>"</p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="testimoni-pagination" style="text-align: center; margin-top: 40px;">
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>" class="pagination-arrow">
                                <ion-icon name="chevron-back-outline"></ion-icon>
                            </a>
                        <?php else: ?>
                            <span class="pagination-arrow disabled">
                                <ion-icon name="chevron-back-outline"></ion-icon>
                            </span>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <?php if ($i == $page): ?>
                                <span class="pagination-number active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?>" class="pagination-number"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>" class="pagination-arrow">
                                <ion-icon name="chevron-forward-outline"></ion-icon>
                            </a>
                        <?php else: ?>
                            <span class="pagination-arrow disabled">
                                <ion-icon name="chevron-forward-outline"></ion-icon>
                            </span>
                        <?php endif; ?>
                    </div>

                    <div style="margin-top: 10px; color: #666; font-size: 14px;">
                        Menampilkan <?php echo ($offset + 1); ?>-<?php echo min($offset + $limit, $total_data); ?> dari
                        <?php echo $total_data; ?> testimoni
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div style="text-align: center; padding: 40px; color: #666;">
                <h3>📝 Belum ada testimoni</h3>
                <p>Jadilah yang pertama memberikan testimoni untuk produk kami!</p>
            </div>
        <?php endif; ?>
    </div>
    <!-- Hero Page -->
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

    <!-- SCRIPT FOR THIS PAGE -->

    <script>
        // Function untuk potong teks max N kata
        function limitWords(text, limit = 15) {
            if (!text) return "";
            const words = text.split(" ");
            if (words.length > limit) {
                return words.slice(0, limit).join(" ") + "...";
            }
            return text;
        }

        // Function untuk load testimoni dengan AJAX
        function loadTestimonis(page = 1) {
            const testimoniContainer = document.getElementById('testimoni-container');
            const loadingHtml = `
        <div style="text-align: center; padding: 40px;">
            <h3>Memuat testimoni...</h3>
        </div>
    `;

            testimoniContainer.innerHTML = loadingHtml;

            fetch(`get-testimonis.php?page=${page}&limit=6`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let html = `
                    <div class="review-title" data-aos="fade-up">
                        <h1>Testimoni Seputar Produk <br />Dolphin Sound</h1>
                        <p>Dengarkan pengalaman nyata dari pelanggan kami.</p>
                    </div>
                `;

                        if (data.testimonis.length > 0) {
                            html += `<div class="ulasan-items" data-aos="fade-up">`;

                            data.testimonis.forEach((testimoni, index) => {
                                const imageIndex = index % 3;
                                const defaultImages = [
                                    './images/package1.jpg',
                                    './images/package2.jpg',
                                    './images/package3.jpg'
                                ];

                                html += `
                            <div class="ulasan-item">
                                <div class="ulasan-item-img">
                                    ${testimoni.foto_testimoni ? 
                                        `<img src="${testimoni.foto_testimoni}" alt="${testimoni.nama_testimoni}" />` : 
                                        `<img src="${defaultImages[imageIndex]}" alt="${testimoni.nama_testimoni}" />`
                                    }
                                </div>
                                <div class="ulasan-item-identity">
                                    <div class="ulasan-item-name">
                                        <h3 style="font-size: 14px;">${testimoni.nama_testimoni}</h3>
                                        <h4 style="font-size: 10px;">${limitWords(testimoni.produk_testimoni, 15)}</h4>
                                    </div>
                                    <div class="ulasan-item-review">
                                        ${getRatingStars(testimoni.rating_testimoni)}
                                        <span style="margin-left: 5px; color: #666; font-size: 10px;">(${testimoni.rating_testimoni}/5)</span>
                                    </div>
                                </div>
                                <div class="ulasan-item-detail">
                                    <p style="font-size: 12px;">"${testimoni.komentar_testimoni}"</p>
                                </div>
                            </div>
                        `;
                            });

                            html += `</div>`;

                            // Pagination
                            if (data.totalPages > 1) {
                                let paginationHTML = `
                            <div class="testimoni-pagination">
                                <div class="pagination">
                        `;

                                // Previous button
                                if (data.currentPage > 1) {
                                    paginationHTML += `
                                <a href="javascript:void(0)" onclick="loadTestimonis(${data.currentPage - 1})" class="pagination-arrow">
                                    <ion-icon name="chevron-back-outline"></ion-icon>
                                </a>
                            `;
                                } else {
                                    paginationHTML += `
                                <span class="pagination-arrow disabled">
                                    <ion-icon name="chevron-back-outline"></ion-icon>
                                </span>
                            `;
                                }

                                // Page numbers
                                for (let p = 1; p <= data.totalPages; p++) {
                                    if (p === data.currentPage) {
                                        paginationHTML += `<span class="pagination-number active">${p}</span>`;
                                    } else {
                                        paginationHTML +=
                                            `<a href="javascript:void(0)" onclick="loadTestimonis(${p})" class="pagination-number">${p}</a>`;
                                    }
                                }

                                // Next button
                                if (data.currentPage < data.totalPages) {
                                    paginationHTML += `
                                <a href="javascript:void(0)" onclick="loadTestimonis(${data.currentPage + 1})" class="pagination-arrow">
                                    <ion-icon name="chevron-forward-outline"></ion-icon>
                                </a>
                            `;
                                } else {
                                    paginationHTML += `
                                <span class="pagination-arrow disabled">
                                    <ion-icon name="chevron-forward-outline"></ion-icon>
                                </span>
                            `;
                                }

                                paginationHTML += `
                                </div>
                                <div style="margin-top: 10px; color: #666; font-size: 14px;">
                                    Menampilkan ${data.start} - ${data.end} dari ${data.totalData} testimoni
                                </div>
                            </div>
                        `;

                                html += paginationHTML;
                            }
                        } else {
                            html += `
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <h3>📝 Belum ada testimoni</h3>
                            <p>Jadilah yang pertama memberikan testimoni!</p>
                        </div>
                    `;
                        }

                        testimoniContainer.innerHTML = html;
                    } else {
                        testimoniContainer.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #666;">
                        <h3>❌ Error</h3>
                        <p>${data.message}</p>
                    </div>
                `;
                    }
                })
                .catch(error => {
                    testimoniContainer.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #666;">
                    <h3>❌ Terjadi kesalahan</h3>
                    <p>Silahkan refresh halaman</p>
                </div>
            `;
                });
        }

        // Function untuk generate rating stars
        function getRatingStars(rating) {
            let stars = '';
            const numericRating = parseInt(rating);
            for (let i = 1; i <= 5; i++) {
                stars += i <= numericRating ?
                    '<ion-icon name="star" style="color: #ffd700;font-size: 12px;"></ion-icon>' :
                    '<ion-icon name="star-outline" style="color: #ccc; font-size: 12px;"></ion-icon>';
            }
            return stars;
        }

        // Load testimoni saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const page = urlParams.get('page') || 1;
            loadTestimonis(parseInt(page));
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
        .testimoni-pagination {
            margin-top: 30px;
        }

        .pagination {
            display: inline-flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
            justify-content: center;
        }

        .pagination-arrow,
        .pagination-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 2px solid #15417c;
            border-radius: 8px;
            text-decoration: none;
            color: #15417c;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .pagination-arrow:hover,
        .pagination-number:hover {
            background: #15417c;
            color: white;
        }

        .pagination-number.active {
            background: #15417c;
            color: white;
            border-color: #15417c;
        }

        .pagination-arrow.disabled {
            border-color: #15417c;
            color: #15417c;
            cursor: not-allowed;
        }

        .pagination-arrow.disabled:hover {
            background: transparent;
            color: #ddd;
        }
    </style>
</body>

</html>