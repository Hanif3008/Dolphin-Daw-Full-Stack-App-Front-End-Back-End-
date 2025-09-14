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
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="./images/Logo-Dolphin-Sound-PNG-Samping.png" type="image/x-icon" />
    <title>Admin Tentang Kami Page</title>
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

    // Ambil data dari tb_tentangkami
    $sql = "SELECT * FROM tb_tentangkami LIMIT 1";
    $result = $conn->query($sql);
    $tentang_data = $result->num_rows > 0 ? $result->fetch_assoc() : [];
    $conn->close();
    ?>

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
            <div class="admin-home-edit">
                <div class="admin-home-page-title">
                    <h3 class="home-page-target">Tentang Kami Edit</h3>
                </div>
            </div>
            <div class="admin-home-page-content">
                <div class="admin-home-page-left">
                    <img src="./images/tentangkami-edit.PNG" alt="" />
                    <img src="./images/video-edit.PNG" alt="" />
                </div>
                <div class="admin-home-page-right">
                    <div class="admin-home-page-formedit">
                        <div class="form-edit-title">
                            <h4>Edit Sesuai Gambar Disamping</h4>
                        </div>
                        <form id="formEditTentangKami" class="form-edit-home" enctype="multipart/form-data">
                            <div class="input-form-edit">
                                <label for="video_tentangkami">Video Profil</label>
                                <input type="file" id="video_tentangkami" name="video_tentangkami" accept="video/*" />
                                <?php if (!empty($tentang_data['video_tentangkami'])): ?>
                                    <div style="margin-top: 5px; color: green; font-size: 14px;">
                                        ✅ Video sudah ada:
                                        <?php echo htmlspecialchars(basename($tentang_data['video_tentangkami'])); ?>
                                        <br>
                                        <a href="<?php echo htmlspecialchars($tentang_data['video_tentangkami']); ?>"
                                            target="_blank" style="color: #2196F3;">Lihat Video</a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="text-area-edit">
                                <textarea id="paragraf_tentangkami" name="paragraf_tentangkami"
                                    placeholder="Masukan Paragraf . . ."><?php echo isset($tentang_data['paragraf_tentangkami']) ? htmlspecialchars($tentang_data['paragraf_tentangkami']) : ''; ?></textarea>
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

    <!-- SCRIPT FOR THIS PAGE -->

    <script>
        document.getElementById('formEditTentangKami').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi paragraf
            const paragraf = document.getElementById('paragraf_tentangkami').value.trim();
            if (paragraf === '') {
                alert('Paragraf tidak boleh kosong!');
                return;
            }

            const wordCount = paragraf.split(/\s+/).filter(word => word.length > 0).length;
            if (wordCount <= 10) {
                alert('Paragraf harus lebih dari 10 kata!');
                return;
            }

            // Validasi file video (jika ada file yang dipilih)
            const videoInput = document.getElementById('video_tentangkami');
            const videoFile = videoInput.files[0];

            if (videoFile) {
                // Validasi tipe file video
                const allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];
                if (!allowedVideoTypes.includes(videoFile.type)) {
                    alert('File video harus berupa MP4, WebM, atau OGG!');
                    return;
                }

                // Validasi ukuran file (max 50MB)
                if (videoFile.size > 50 * 1024 * 1024) {
                    alert('File video terlalu besar! Maksimal 50MB.');
                    return;
                }
            }

            // Konfirmasi perubahan
            if (confirm('Apakah Anda yakin ingin mengubah data tentang kami ini?')) {
                // Kirim data via AJAX dengan FormData
                const formData = new FormData(this);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'update-tentangkami.php', true);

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

                xhr.send(formData);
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
</body>

</html>