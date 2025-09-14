<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/produk.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Produk</title>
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
    <!-- DB_CONNECTION-PRODUK-THUMBNAIL -->
    <?php
    include 'db_connection.php';

    // Ambil data produk dari database (contoh ambil produk pertama)
    $sql = "SELECT * FROM tb_produk_thumbnail LIMIT 1";
    $result = $conn->query($sql);

    // Default values jika data tidak ditemukan
    $default_data = [
        'nama_produk' => 'DS-80',
        'tipe_produk' => 'Over-ear / On-ear',
        'driver_produk' => '40 mm',
        'frekuensi_respons' => '20Hz - 20 kHz',
        'impedansi_produk' => '32 Ohm',
        'sensitivitas_produk' => '98 dB ± 3dB',
        'konektor_produk' => '3.5mm gold plated',
        'panjang_kabel_produk' => '1.2 meter - 2 meter',
        'foto_produk' => './images/headset.png'
    ];

    if ($result->num_rows > 0) {
        $produk = $result->fetch_assoc();
    } else {
        $produk = $default_data;
    }

    $conn->close();
    ?>
    <!-- DB_CONNECTION-PRODUK-THUMBNAIL -->
    <div class="hero-page" id="produk-kami-container">
        <div class="produk-kami">
            <div class="produk-kami-left" data-aos="fade-right">
                <div class="produk-kami-title">
                    <h1><?php echo htmlspecialchars($produk['nama_produk']); ?></h1>
                    <h3>Dengarkan Dunia Dalam Sempurna</h3>
                </div>
                <div class="produk-kami-item">
                    <ul>
                        <?php if (!empty($produk['tipe_produk'])): ?>
                            <li>Tipe : <?php echo htmlspecialchars($produk['tipe_produk']); ?></li>
                        <?php endif; ?>

                        <?php if (!empty($produk['driver_produk'])): ?>
                            <li>Driver : <?php echo htmlspecialchars($produk['driver_produk']); ?></li>
                        <?php endif; ?>

                        <?php if (!empty($produk['frekuensi_respons'])): ?>
                            <li>Frekuensi Respons : <?php echo htmlspecialchars($produk['frekuensi_respons']); ?></li>
                        <?php endif; ?>

                        <?php if (!empty($produk['impedansi_produk'])): ?>
                            <li>Impedansi : <?php echo htmlspecialchars($produk['impedansi_produk']); ?></li>
                        <?php endif; ?>

                        <?php if (!empty($produk['sensitivitas_produk'])): ?>
                            <li>Sensitivitas : <?php echo htmlspecialchars($produk['sensitivitas_produk']); ?></li>
                        <?php endif; ?>

                        <?php if (!empty($produk['konektor_produk'])): ?>
                            <li>Konektor : <?php echo htmlspecialchars($produk['konektor_produk']); ?></li>
                        <?php endif; ?>

                        <?php if (!empty($produk['panjang_kabel_produk'])): ?>
                            <li>Panjang Kabel : <?php echo htmlspecialchars($produk['panjang_kabel_produk']); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="produk-kami-right" data-aos="fade-left">
                <img src="<?php echo htmlspecialchars($produk['foto_produk']); ?>"
                    alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" />
            </div>
        </div>
    </div>
    <!-- Hero Page -->
    <!-- Produk Showcase Page -->
    <!-- Highlighted Product -->
    <!-- DB PRODUCT SHOWCASE CONNECTION -->
    <?php
    include 'db_connection.php';

    // Pagination settings
    $limit = 9; // Jumlah produk per halaman (kelipatan 3 untuk layout grid)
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

    $conn->close();
    ?>
    <!-- DB PRODUCT SHOWCASE CONNECTION -->
    <div class="showcaseproduct">
        <div class="showcaseproduct-title" data-aos="fade-up">
            <h1>Product Showcase</h1>
            <p>Rasakan masa depan suara dengan teknologi audio terkini. Kami menghadirkan produk-produk inovatif dari
                brand terpercaya yang dirancang untuk memberikan pengalaman mendengar yang imersif dan memukau.</p>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="showcaseproduct-items" data-aos="fade-up">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="showcaseproduct-item">
                        <h3><?php echo htmlspecialchars($row['nama_produk']); ?></h3>
                        <div class="showcaseproduct-content">
                            <video controls preload="metadata" controlsList="nodownload" playsinline crossorigin="anonymous"
                                style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                                <source src="<?php echo htmlspecialchars($row['video_produk']); ?>" type="video/mp4" />
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="product-pagination" style="text-align: center; margin-top: 30px;">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" style="display: inline-block; padding: 8px 16px; margin: 0 5px; border: 1px solid #ddd; 
                          text-decoration: none; color: <?php echo $i == $page ? '#fff' : '#333'; ?>;
                          background: <?php echo $i == $page ? '#4CAF50' : '#f9f9f9'; ?>;
                          border-radius: 4px;">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="no-products" style="text-align: center; padding: 40px; color: #666;">
                <h3>📦 Belum ada produk yang ditampilkan</h3>
                <p>Silahkan kembali lagi nanti untuk melihat produk-produk kami.</p>
            </div>
        <?php endif; ?>
    </div>
    <!-- Highlighted Product -->
    <!-- Apa Kata Mereka -->
    <!-- <div class="reviews">
        <div class="review-title" data-aos="fade-up">
            <h1>Apa Kata Mereka?</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia debitis reprehenderit repellendus esse
                illo, magni laudantium. Tempora, rerum soluta? Est.</p>
        </div>
        <div class="ulasan-items" data-aos="fade-up">
            <div class="ulasan-item">
                <div class="ulasan-item-img">
                    <img src="images/package1.jpg" alt="" />
                </div>
                <div class="ulasan-item-identity">
                    <div class="ulasan-item-name">
                        <h3>Rendi Satria</h3>
                        <h4>DS5A MK6</h4>
                    </div>
                    <div class="ulasan-item-review">
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                    </div>
                </div>
                <div class="ulasan-item-detail">
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolorem aliquam nisi quae? Maxime
                        officiis tenetur ratione nihil fuga perferendis, dolor hic eaque perspiciatis vero quaerat
                        voluptas libero neque necessitatibus! Vero.</p>
                </div>
            </div>
            <div class="ulasan-item">
                <div class="ulasan-item-img">
                    <img src="images/package2.jpg" alt="" />
                </div>
                <div class="ulasan-item-identity">
                    <div class="ulasan-item-name">
                        <h3>Rendi Satria</h3>
                        <h4>DS5A MK6</h4>
                    </div>
                    <div class="ulasan-item-review">
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                    </div>
                </div>
                <div class="ulasan-item-detail">
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolorem aliquam nisi quae? Maxime
                        officiis tenetur ratione nihil fuga perferendis, dolor hic eaque perspiciatis vero quaerat
                        voluptas libero neque necessitatibus! Vero.</p>
                </div>
            </div>
            <div class="ulasan-item">
                <div class="ulasan-item-img">
                    <img src="images/package3.jpg" alt="" />
                </div>
                <div class="ulasan-item-identity">
                    <div class="ulasan-item-name">
                        <h3>Rendi Satria</h3>
                        <h4>DS5A MK6</h4>
                    </div>
                    <div class="ulasan-item-review">
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                        <ion-icon name="star-outline"></ion-icon>
                    </div>
                </div>
                <div class="ulasan-item-detail">
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Dolorem aliquam nisi quae? Maxime
                        officiis tenetur ratione nihil fuga perferendis, dolor hic eaque perspiciatis vero quaerat
                        voluptas libero neque necessitatibus! Vero.</p>
                </div>
            </div>
        </div>
    </div> -->
    <!-- Apa Kata Mereka -->
    <!-- Produk Showcase Page -->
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



    <style>
        /* Container utama showcase product */
        .showcaseproduct {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Judul showcase */
        .showcaseproduct-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .showcaseproduct-title h1 {
            font-size: 2.5rem;
            color: #f1f1f1;
            margin-bottom: 15px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .showcaseproduct-title p {
            font-size: 1.1rem;
            color: #f1f1f1;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Container untuk item produk */
        .showcaseproduct-items {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }

        /* Item produk individual */
        .showcaseproduct-item {
            /* background: #fff; */
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .showcaseproduct-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .showcaseproduct-item h3 {
            padding: 20px 20px 15px;
            margin: 0;
            font-size: 1.2rem;
            color: #f1f1f1;
            text-align: center;
            font-weight: 600;
            text-transform: capitalize;
        }

        .showcaseproduct-content {
            padding: 0 20px 20px;
        }

        /* Styling untuk video */
        .showcaseproduct-content video {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
        }

        /* Pagination */
        .product-pagination {
            display: flex;
            justify-content: center;
            margin-top: 50px;
            gap: 8px;
        }

        .product-pagination a {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid #e0e0e0;
            text-decoration: none;
            color: #3498db;
            background: #fff;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .product-pagination a:hover {
            background: #f8f9fa;
            border-color: #3498db;
        }

        .product-pagination a:active,
        .product-pagination a:focus {
            background: #3498db;
            color: #fff;
            border-color: #3498db;
        }

        /* State aktif untuk pagination */
        .product-pagination a[style*="background: #4CAF50"],
        .product-pagination a[style*="background:#4CAF50"] {
            background: #3498db !important;
            color: #fff !important;
            border-color: #3498db !important;
        }

        /* Tampilan ketika tidak ada produk */
        .no-products {
            text-align: center;
            padding: 60px 20px;
            color: #f1f1f1;
            background-color: #061626;
            border-radius: 10px;
        }

        .no-products h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: #f1f1f1;
        }

        .no-products p {
            font-size: 1.1rem;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
            color: #f1f1f1;
        }

        /* Responsivitas untuk tablet */
        @media (max-width: 992px) {
            .showcaseproduct-items {
                grid-template-columns: repeat(2, 1fr);
            }

            .showcaseproduct-title h1 {
                font-size: 2.2rem;
            }
        }

        /* Responsivitas untuk mobile */
        @media (max-width: 576px) {
            .showcaseproduct-items {
                grid-template-columns: 1fr;
            }

            .showcaseproduct-title h1 {
                font-size: 2rem;
            }

            .showcaseproduct {
                padding: 30px 15px;
            }

            .product-pagination {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 420px) {
            .no-products {
                text-align: center;
                padding: 60px 20px;
                color: #f1f1f1;
            }

            .no-products h3 {
                font-size: 19px;
                margin-bottom: 15px;
                color: #f1f1f1;
            }

            .no-products p {
                font-size: 11px;
                max-width: 500px;
                margin: 0 auto;
                line-height: 1.6;
                color: #f1f1f1;
            }

            .showcaseproduct-title h1 {
                font-size: 24px;
                color: #f1f1f1;
                margin-bottom: 15px;
                font-weight: 700;
                text-transform: capitalize;
            }

            .showcaseproduct-title p {
                font-size: 12px;
                color: #f1f1f1;
                max-width: 700px;
                margin: 0 auto;
                line-height: 1.6;
            }
        }

        /* PRODUCT SHOWCASE */
    </style>







    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>
</body>

</html>