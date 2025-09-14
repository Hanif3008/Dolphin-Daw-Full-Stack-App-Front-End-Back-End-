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
    <link rel="stylesheet" href="./css/artikel.css" />
    <link rel="stylesheet" href="./css/artikel-detail.css" />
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

            // Ambil ID dari URL
            $id_artikel = isset($_GET['id']) ? (int)$_GET['id'] : 0;

            // Ambil data artikel berdasarkan ID
            $sql = "SELECT * FROM tb_artikel WHERE id_artikel = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id_artikel);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $artikel = $result->fetch_assoc();
            } else {
                // Redirect atau tampilkan error jika artikel tidak ditemukan
                header('Location: admin-artikel.php');
                exit();
            }

            $stmt->close();
            $conn->close();
            ?>

            <div class="admin-home-edit">
                <div class="admin-home-page-title">
                    <h3 class="home-page-target">Artikel Detail</h3>
                </div>
            </div>
            <div class="hero-page" id="artikel-details">
                <div class="artikel-detail" style="background-color: #1b262c; width: 70%">
                    <div class="artikel-head-title">
                        <div class="artikel-title-img">
                            <?php if (!empty($artikel['foto_artikel'])): ?>
                                <img src="<?php echo htmlspecialchars($artikel['foto_artikel']); ?>"
                                    alt="<?php echo htmlspecialchars($artikel['judul_artikel']); ?>" />
                            <?php else: ?>
                                <img src="images/artikel2.jpg"
                                    alt="<?php echo htmlspecialchars($artikel['judul_artikel']); ?>" />
                            <?php endif; ?>
                        </div>
                        <div class="artikel-title">
                            <h2><?php echo htmlspecialchars($artikel['judul_artikel']); ?></h2>
                            <p><?php echo date('d-m-Y', strtotime($artikel['tanggal_artikel'])); ?></p>
                        </div>
                    </div>
                    <div class="artikel-isi">
                        <div class="artikel-paragraf">
                            <?php if (!empty($artikel['paragraf1_artikel'])): ?>
                                <p class="paragraf1"><?php echo nl2br(htmlspecialchars($artikel['paragraf1_artikel'])); ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($artikel['paragraf2_artikel'])): ?>
                                <p class="paragraf2"><?php echo nl2br(htmlspecialchars($artikel['paragraf2_artikel'])); ?>
                                </p>
                            <?php endif; ?>

                            <?php if (!empty($artikel['paragraf3_artikel'])): ?>
                                <p class="paragraf3"><?php echo nl2br(htmlspecialchars($artikel['paragraf3_artikel'])); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Kembali -->
            <div style="text-align: center; margin: 20px 0;">
                <a href="admin-artikel.php"
                    style="display: inline-block; padding: 10px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 5px;">
                    ← Kembali ke Daftar Artikel
                </a>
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
    <!-- SCRIPT Package -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <!-- SCRIPT customized -->
    <script src="js/script.js"></script>
    <script src="js/main.js"></script>
</body>

</html>