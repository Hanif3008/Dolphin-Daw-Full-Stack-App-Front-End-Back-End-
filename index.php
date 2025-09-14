<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Dolpin Daw</title>
</head>

<body>
    <!-- Navigation Bar -->
    <header class="navigation-bar">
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
    <!-- DB CONNECTION PARAGRAF EDIT -->
    <?php
    include 'db_connection.php';

    $sql = "SELECT p_landingpage FROM tb_home_paragraf LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $landing_page_text = $row['p_landingpage'];
    } else {
        $landing_page_text = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Non asperiores esse omnis soluta repellendus
                mollitia accusamus quaerat reprehenderit libero, sequi quae itaque voluptates numquam, harum beatae
                ipsum sapiente illum eligendi.';
    }

    $conn->close();
    ?>
    <!-- DB CONNECTION PARAGRAF EDIT END -->
    <div class="hero-page" data-aos="fade-up">
        <div class="hero-page-content">
            <h1>
                Distributor Resmi <br />
                Produk Dolphin Sound
            </h1>
            <p><?php echo $landing_page_text; ?></p>
            <a href="tentangkami.php">Learn More</a>
        </div>
    </div>
    <!-- Hero Page -->
    <!-- Product Page -->
    <!-- DB CONNECTION PRODUCT PAGE -->
    <?php
    include 'db_connection.php';

    // Ambil data produk dari database
    $sql = "SELECT nama_produk, paragraf_produk, foto_produk FROM tb_produk_thumbnail LIMIT 1";
    $result = $conn->query($sql);

    // Default values jika data tidak ditemukan
    $nama_produk = "Product Name";
    $paragraf_produk = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis repudiandae, unde quos et in quod dignissimos excepturi fugiat! Repudiandae distinctio soluta impedit deserunt quaerat ipsum nihil reiciendis mollitia sit quis.";
    $foto_produk = "images/headphone.png"; // Default image

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nama_produk = $row['nama_produk'];
        $paragraf_produk = $row['paragraf_produk'];
        $foto_produk = $row['foto_produk'];
    }

    $conn->close();
    ?>
    <!-- DB CONNECTION PRODUCT PAGE -->
    <div class="product-page">
        <div class="product-page-content">
            <div class="product-page-content-left" data-aos="fade-right">
                <h4>Newest Release !</h4>
                <h1><?php echo htmlspecialchars($nama_produk); ?></h1>
                <p><?php echo htmlspecialchars($paragraf_produk); ?></p>
                <a href="produk.php">Learn More</a>
            </div>
            <div class="product-page-content-right" data-aos="fade-left">
                <img src="<?php echo htmlspecialchars($foto_produk); ?>"
                    alt="<?php echo htmlspecialchars($nama_produk); ?>" loading="lazy" />
            </div>
        </div>
    </div>
    <!-- Product Page -->
    <!-- Our Product -->
    <!-- DB CONNECTION PARAGRAF EDIT -->
    <?php
    include 'db_connection.php';

    $sql = "SELECT p_ourproduct FROM tb_home_paragraf LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $ourproduct_text = $row['p_ourproduct'];
    } else {
        $ourproduct_text = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Non asperiores esse omnis soluta repellendus
                mollitia accusamus quaerat reprehenderit libero, sequi quae itaque voluptates numquam, harum beatae
                ipsum sapiente illum eligendi.';
    }


    $conn->close();
    ?>
    <!-- DB CONNECTION PARAGRAF EDIT -->
    <div class="our-product">
        <div class="our-product-title" data-aos="fade-up">
            <h1>Our Product</h1>
            <p><?php echo $ourproduct_text ?></p>
        </div>
        <div class="our-product-items" data-aos="fade-up">
            <div class="our-product-item">
                <h3>Headphone</h3>
                <div class="image-container">
                    <img src="images/card-headphone.png" alt="" loading="lazy" />
                </div>
            </div>
            <div class="our-product-item">
                <h3>Microphone</h3>
                <div class="image-container">
                    <img src="images/card-mic.png" alt="" loading="lazy" />
                </div>
            </div>
            <div class="our-product-item">
                <h3>Soundcard</h3>
                <div class="image-container">
                    <img src="images/card-sound.png" alt="" loading="lazy" />
                </div>
            </div>
            <div class="our-product-item">
                <h3>Speakers</h3>
                <div class="image-container">
                    <img src="images/card-speaker.png" alt="" loading="lazy" />
                </div>
            </div>
        </div>
    </div>
    <!-- Our Product -->
    <!-- Review -->
    <!-- DB CONNECTION PARAGRAF EDIT -->
    <?php
    include 'db_connection.php';

    $sql = "SELECT p_homereview FROM tb_home_paragraf LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $homereview_text = $row['p_homereview'];
    } else {
        $homereview_text = 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Non asperiores esse omnis soluta repellendus
                mollitia accusamus quaerat reprehenderit libero, sequi quae itaque voluptates numquam, harum beatae
                ipsum sapiente illum eligendi.';
    }

    $conn->close();
    ?>
    <!-- DB CONNECTION PARAGRAF EDIT -->
    <?php
    include 'db_connection.php'; // koneksi ke db_dolphindaw

    // Ambil data testimoni
    $query = "SELECT * FROM tb_testimoni ORDER BY id_testimoni DESC";
    $result = $conn->query($query);
    ?>

    <div class="reviews">
        <div class="review-title" data-aos="fade-up">
            <h1>Apa Kata Mereka?</h1>
            <p><?php echo $homereview_text; ?></p>
        </div>

        <div class="review-container" data-aos="fade-up">
            <button id="prevButton" class="slider-nav-button prev-button">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </button>
            <button id="nextButton" class="slider-nav-button next-button">
                <ion-icon name="chevron-forward-outline"></ion-icon>
            </button>

            <div class="review-items" id="reviewSlider">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="review-item">
                            <div class="review-item-top">
                                <div class="review-item-top-name">
                                    <div class="review-item-top-user">
                                        <ion-icon class="user" name="person-circle-outline"></ion-icon>
                                    </div>
                                    <div class="review-top-item-username">
                                        <h4 style="font-size: 12px;">
                                            <?php
                                            echo htmlspecialchars(mb_strimwidth($row['nama_testimoni'], 0, 15, "...", "UTF-8"));
                                            ?>
                                        </h4>

                                        <h5 style="font-size: 10px;">
                                            <?php
                                            echo htmlspecialchars(mb_strimwidth($row['produk_testimoni'], 0, 15, "...", "UTF-8"));
                                            ?>
                                        </h5>
                                        </h5>
                                    </div>
                                </div>
                                <div class="review-item-top-star">
                                    <?php
                                    $rating = (int)$row['rating_testimoni'];
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $rating): ?>
                                            <ion-icon name="star" style="font-size: 10px;"></ion-icon>
                                        <?php else: ?>
                                            <ion-icon name="star-outline" style="font-size: 10px;"></ion-icon>
                                    <?php endif;
                                    endfor;
                                    ?>
                                </div>
                            </div>
                            <div class="review-item-bottom">
                                <p><?php echo htmlspecialchars($row['komentar_testimoni']); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p style="padding:20px; text-align:center;">Belum ada testimoni.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- <div class="slider-dots" id="sliderDots" data-aos="fade-up"></div> -->
        <br>
        <div class="review-button" data-aos="fade-up">
            <a href="testimoni.php">Learn More</a>
        </div>
    </div>

    <!-- Review -->
    <!-- Highlighted Product -->
    <!-- DB CONNECTION HIGHLIGHTED PRODUCT -->
    <?php
    include 'db_connection.php';

    // Ambil data dari tb_highlighted_product
    $sql = "SELECT * FROM tb_highlighted_product LIMIT 1";
    $result = $conn->query($sql);

    // Default values
    $vp_paragraf = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nam quia suscipit nulla fugit ipsa quam dignissimos corrupti, perspiciatis quod praesentium.";
    $video_product1 = "images/video-stereo.mp4?v=1";
    $video_product2 = "images/video-stereo.mp4";
    $video_product3 = "images/video-stereo.mp4";

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $vp_paragraf = $row['vp_paragraf'] ?? $vp_paragraf;
        $video_product1 = $row['video_product1'] ?? $video_product1;
        $video_product2 = $row['video_product2'] ?? $video_product2;
        $video_product3 = $row['video_product3'] ?? $video_product3;
    }

    $conn->close();
    ?>
    <!-- DB CONNECTION HIGHLIGHTED PRODUCT -->
    <div class="highlighted-product">
        <div class="highlighted-product-title" data-aos="fade-up">
            <h1>Highlighted Product</h1>
            <p><?php echo htmlspecialchars($vp_paragraf); ?></p>
        </div>
        <div class="highlighted-product-items" data-aos="fade-up">
            <!-- Video 1 -->
            <div class="highlighted-product-item">
                <div class="highlighted-product-content">
                    <video controls preload="metadata" playsinline>
                        <source src="<?php echo htmlspecialchars($video_product1); ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>

            <!-- Video 2 -->
            <div class="highlighted-product-item">
                <div class="highlighted-product-content">
                    <video controls preload="metadata" controlsList="nodownload" playsinline crossorigin="anonymous">
                        <source src="<?php echo htmlspecialchars($video_product2); ?>" type="video/mp4" />
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>

            <!-- Video 3 -->
            <div class="highlighted-product-item">
                <div class="highlighted-product-content">
                    <video controls preload="metadata" controlsList="nodownload" playsinline crossorigin="anonymous">
                        <source src="<?php echo htmlspecialchars($video_product3); ?>" type="video/mp4" />
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </div>
    <!-- Highlighted Product -->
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

    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>
</body>

</html>