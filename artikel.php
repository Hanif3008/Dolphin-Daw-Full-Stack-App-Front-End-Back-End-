<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./css/style.css" />
    <link rel="stylesheet" href="./css/artikel.css" />
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Artikel</title>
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

    // Ambil semua artikel
    $sql = "SELECT * FROM tb_artikel ORDER BY id_artikel DESC";
    $result = $conn->query($sql);

    // fungsi potong paragraf jadi maksimal 50 kata
    function limit_words($string, $word_limit)
    {
        $words = explode(" ", $string);
        return implode(" ", array_splice($words, 0, $word_limit));
    }
    ?>

    <!-- Hero Page -->
    <div class="hero-page" id="artikel-page">
        <div class="review-title" data-aos="fade-up">
            <h1>Artikel Seputar Produk <br />Dolphin Sound</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Mollitia debitis reprehenderit repellendus esse
                illo, magni laudantium. Tempora, rerum soluta? Est.</p>
        </div>
        <div class="artikel-items" id="artikelContainer" data-aos="fade-up">
            <!-- Artikel akan dimuat dengan AJAX -->
        </div>
    </div>
    <!-- Hero Page -->

    <?php $conn->close(); ?>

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

    <script>
        function loadArtikel(page = 1) {
            let xhr = new XMLHttpRequest();
            xhr.open("GET", "get-artikel.php?page=" + page, true);
            xhr.onload = function() {
                if (this.status === 200) {
                    document.getElementById("artikelContainer").innerHTML = this.responseText;
                }
            };
            xhr.send();
        }

        // load pertama kali
        document.addEventListener("DOMContentLoaded", function() {
            loadArtikel(1);
        });
    </script>


    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>

    <style>
        .all-produk-pagination {
            margin-top: 20px;
            text-align: center;
            /* background-color: aqua; */
            width: 100%;
            position: absolute;
            bottom: -50px;
            left: 0;
        }

        .all-produk-pagination ul.pagination {
            list-style: none;
            display: inline-flex;
            padding: 0;
            margin: 0;
            gap: 5px;
        }

        .all-produk-pagination ul.pagination li {
            display: inline;
        }

        .all-produk-pagination ul.pagination li a {
            display: block;
            padding: 8px 14px;
            border: 1px solid #3498db;
            color: #3498db;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .all-produk-pagination ul.pagination li.active a {
            background-color: #3498db;
            color: #fff;
        }

        .all-produk-pagination ul.pagination li a:hover {
            background-color: #2980b9;
            color: #fff;
        }

        .all-produk-pagination ul.pagination li.disabled a {
            color: #ccc;
            border-color: #ccc;
            cursor: not-allowed;
        }
    </style>

</body>

</html>