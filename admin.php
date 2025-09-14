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
    <title>Admin Page</title>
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
        <div class="admin-home-page">
            <div class="admin-edit-all-menu">
                <h2><a href="admin.php">Home</a></h2>
                <h2><a href="admin-produk.php">Produk</a></h2>
                <h2><a href="admin-dealer.php">Dealer</a></h2>
                <h2><a href="admin-artikel.php">Artikel</a></h2>
                <h2><a href="admin-tentangkami.php">Tentang Kami</a></h2>
                <h2><a href="admin-testimoni.php">Testimoni</a></h2>
            </div>
            <div class="admin-home-edit">
                <div class="admin-home-page-title">
                    <h3 class="home-page-target">Home Page Edit</h3>
                </div>
                <!-- AMBIL DATA DARI DATABASE -->
                <?php
                include 'db_connection.php';

                // Ambil semua data dari database
                $sql = "SELECT * FROM tb_home_paragraf LIMIT 1";
                $result = $conn->query($sql);
                $current_data = array();

                if ($result->num_rows > 0) {
                    $current_data = $result->fetch_assoc();
                }

                $conn->close();
                ?>
                <!-- AMBIL DATA DARI DATABASE END-->
                <!-- LANDING PAGE FORM -->
                <div class="admin-home-page-content">
                    <div class="admin-home-page-left">
                        <img src="./images/home-page-edit.PNG" alt="" />
                    </div>
                    <div class="admin-home-page-right">
                        <div class="admin-home-page-formedit">
                            <div class="form-edit-title">
                                <h4>Edit Paragraf Landing Page</h4>
                            </div>
                            <form id="formEditLanding" class="form-edit-home">
                                <div class="text-area-edit">
                                    <textarea name="p_landingpage" id="p_landingpage"
                                        placeholder="Masukan Paragraf . . ."><?php echo isset($current_data['p_landingpage']) ? htmlspecialchars($current_data['p_landingpage']) : ''; ?></textarea>
                                </div>
                                <button type="submit">Konfirmasi Edit Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- LANDING PAGE FORM END-->
                <!-- PRODUCT-THUMBNAIL FORM  -->
                <?php
                include 'db_connection.php';

                // Ambil data produk yang ada dari database
                $sql = "SELECT * FROM tb_produk_thumbnail LIMIT 1";
                $result = $conn->query($sql);
                $produk_data = array();

                if ($result->num_rows > 0) {
                    $produk_data = $result->fetch_assoc();
                }

                $conn->close();
                ?>
                <div class="admin-home-page-content">
                    <div class="admin-home-page-left">
                        <img src="./images/produk-edit-admin.PNG" alt="" />
                        <img src="./images/produk-admin-edit.PNG" alt="" />
                    </div>
                    <div class="admin-home-page-right">
                        <div class="admin-home-page-formedit">
                            <div class="form-edit-title">
                                <h4>Edit Produk</h4>
                            </div>
                            <form id="formEditProduk" class="form-edit-home" enctype="multipart/form-data">
                                <div class="input-form-edit">
                                    <label for="nama_produk">Nama Produk</label>
                                    <input type="text" id="nama_produk" name="nama_produk"
                                        placeholder="Isi Nama Produk . . ."
                                        value="<?php echo isset($produk_data['nama_produk']) ? htmlspecialchars($produk_data['nama_produk']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="tipe_produk">Tipe Produk</label>
                                    <input type="text" id="tipe_produk" name="tipe_produk"
                                        placeholder="Isi Tipe Produk . . ."
                                        value="<?php echo isset($produk_data['tipe_produk']) ? htmlspecialchars($produk_data['tipe_produk']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="driver_produk">Driver Produk</label>
                                    <input type="text" id="driver_produk" name="driver_produk"
                                        placeholder="Isi Driver Produk . . ."
                                        value="<?php echo isset($produk_data['driver_produk']) ? htmlspecialchars($produk_data['driver_produk']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="frekuensi_respons">Frekuensi Respons</label>
                                    <input type="text" id="frekuensi_respons" name="frekuensi_respons"
                                        placeholder="Isi Frekuensi Respons . . ."
                                        value="<?php echo isset($produk_data['frekuensi_respons']) ? htmlspecialchars($produk_data['frekuensi_respons']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="impedansi_produk">Impedansi Produk</label>
                                    <input type="text" id="impedansi_produk" name="impedansi_produk"
                                        placeholder="Isi Impedansi Produk . . ."
                                        value="<?php echo isset($produk_data['impedansi_produk']) ? htmlspecialchars($produk_data['impedansi_produk']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="sensitivitas_produk">Sensitivitas Produk</label>
                                    <input type="text" id="sensitivitas_produk" name="sensitivitas_produk"
                                        placeholder="Isi Sensitivitas Produk . . ."
                                        value="<?php echo isset($produk_data['sensitivitas_produk']) ? htmlspecialchars($produk_data['sensitivitas_produk']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="konektor_produk">Konektor Produk</label>
                                    <input type="text" id="konektor_produk" name="konektor_produk"
                                        placeholder="Isi Konektor Produk . . ."
                                        value="<?php echo isset($produk_data['konektor_produk']) ? htmlspecialchars($produk_data['konektor_produk']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="panjang_kabel_produk">Panjang Kabel Produk</label>
                                    <input type="text" id="panjang_kabel_produk" name="panjang_kabel_produk"
                                        placeholder="Isi Panjang Kabel Produk . . ."
                                        value="<?php echo isset($produk_data['panjang_kabel_produk']) ? htmlspecialchars($produk_data['panjang_kabel_produk']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit" style="margin-top: 10px; margin-bottom: 10px;">
                                    <div class="input-form-special">
                                        <div style="position: relative;">
                                            <input type="file" id="foto_produk" name="foto_produk"
                                                accept=".jpg,.jpeg,.png"
                                                style="position: absolute;left: 0;top: 0;width: 100%;height: 100%;opacity: 0;cursor: pointer;z-index: 2;" />
                                            <div style="padding: 12px 20px;border: 2px solid #15417c;border-radius: 8px;background-color: #15417c;color: white;font-size: 14px;font-weight: bold;text-align: center;cursor: pointer;transition: all 0.3s ease;z-index: 1;"
                                                onmouseover="this.style.backgroundColor='#15417c'; this.style.borderColor='#15417c'"
                                                onmouseout="this.style.backgroundColor='#15417c'; this.style.borderColor='#15417c'">
                                                📁 Pilih File Foto
                                            </div>
                                        </div>
                                    </div>
                                    <?php if (!empty($produk_data['foto_produk'])): ?>
                                        <div style="margin-bottom: 10px; text-align: center;">
                                            <img src="<?php echo htmlspecialchars($produk_data['foto_produk']); ?>"
                                                alt="Current Photo"
                                                style="max-width: 200px; max-height: 200px; border: 2px solid #15417c; border-radius: 5px; padding: 5px;" />
                                            <div style="color: #4CAF50; font-size: 14px; margin-top: 5px;">
                                                <strong>✅ Foto saat ini</strong>
                                            </div>
                                            <div style="font-size: 12px; color: #666;">
                                                <?php echo htmlspecialchars(basename($produk_data['foto_produk'])); ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <script>
                                    // Update status ketika file dipilih
                                    document.getElementById('foto_produk').addEventListener('change', function(e) {
                                        const statusDiv = document.getElementById('file-status');
                                        if (this.files.length > 0) {
                                            statusDiv.innerHTML =
                                                '<span style="color: #2196F3;">📁 File terpilih: ' + this.files[0]
                                                .name + '</span>';
                                        } else {
                                            <?php if (!empty($produk_data['foto_produk'])): ?>
                                                statusDiv.innerHTML =
                                                    '<span style="color: #15417c;">✓ Foto sudah ada di database</span>';
                                            <?php else: ?>
                                                statusDiv.innerHTML =
                                                    '<span style="color: #f44336;">✗ Belum ada foto produk</span>';
                                            <?php endif; ?>
                                        }
                                    });
                                </script>
                                <div class="text-area-edit">
                                    <textarea id="paragraf_produk" name="paragraf_produk"
                                        placeholder="Masukan Paragraf . . ."><?php echo isset($produk_data['paragraf_produk']) ? htmlspecialchars($produk_data['paragraf_produk']) : ''; ?></textarea>
                                </div>
                                <button type="submit">Konfirmasi Edit Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- PRODUCT-THUMBNAIL FORM  -->
                <!-- OUR PRODUCT FORM -->
                <div class="admin-home-page-content">
                    <div class="admin-home-page-left">
                        <img src="./images/our-product-home.PNG" alt="" />
                    </div>
                    <div class="admin-home-page-right">
                        <div class="admin-home-page-formedit">
                            <div class="form-edit-title">
                                <h4>Edit Paragraf Our Product</h4>
                            </div>
                            <form id="formEditOurProduct" class="form-edit-home">
                                <div class="text-area-edit">
                                    <textarea name="p_ourproduct" id="p_ourproduct"
                                        placeholder="Masukan Paragraf . . ."><?php echo isset($current_data['p_ourproduct']) ? htmlspecialchars($current_data['p_ourproduct']) : ''; ?></textarea>
                                </div>
                                <button type="submit">Konfirmasi Edit Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- OUR PRODUCT FORM END-->
                <!-- REVIEW PARAGRAF FORM -->
                <div class="admin-home-page-content">
                    <div class="admin-home-page-left">
                        <img src="./images/review-home-edit.PNG" alt="" />
                    </div>
                    <div class="admin-home-page-right">
                        <div class="admin-home-page-formedit">
                            <div class="form-edit-title">
                                <h4>Edit Paragraf Home Review</h4>
                            </div>
                            <form id="formEditHomeReview" class="form-edit-home">
                                <div class="text-area-edit">
                                    <textarea name="p_homereview" id="p_homereview"
                                        placeholder="Masukan Paragraf . . ."><?php echo isset($current_data['p_homereview']) ? htmlspecialchars($current_data['p_homereview']) : ''; ?></textarea>
                                </div>
                                <button type="submit">Konfirmasi Edit Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- REVIEW PARAGRAF FORM END-->
                <!-- DB CONNECTION HIGHLIGHTED PRODUCT -->
                <?php
                include 'db_connection.php';

                // Ambil data dari tb_highlighted_product
                $sql = "SELECT * FROM tb_highlighted_product LIMIT 1";
                $result = $conn->query($sql);
                $highlight_data = $result->num_rows > 0 ? $result->fetch_assoc() : [];
                $conn->close();
                ?>
                <!-- DB CONNECTION HIGHLIGHTED PRODUCT -->
                <div class="admin-home-page-content">
                    <div class="admin-home-page-left">
                        <img src="./images/highlighted-product-home.PNG" alt="" />
                    </div>
                    <div class="admin-home-page-right">
                        <div class="admin-home-page-formedit">
                            <div class="form-edit-title">
                                <h4>Edit Highlighted Product</h4>
                            </div>
                            <form id="formEditHighlight" class="form-edit-home" enctype="multipart/form-data">
                                <!-- Video Product 1 -->
                                <div class="input-form-edit">
                                    <label for="video_product1">Video Product 1</label>
                                    <input type="file" id="video_product1" name="video_product1" accept="video/*" />
                                    <?php if (!empty($highlight_data['video_product1'])): ?>
                                        <div style="margin-top: 5px; color: green; font-size: 14px;">
                                            ✅ Video sudah ada:
                                            <?php echo htmlspecialchars(basename($highlight_data['video_product1'])); ?>
                                            <br>
                                            <a href="<?php echo htmlspecialchars($highlight_data['video_product1']); ?>"
                                                target="_blank" style="color: #2196F3;">Lihat Video</a>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Video Product 2 -->
                                <div class="input-form-edit">
                                    <label for="video_product2">Video Product 2</label>
                                    <input type="file" id="video_product2" name="video_product2" accept="video/*" />
                                    <?php if (!empty($highlight_data['video_product2'])): ?>
                                        <div style="margin-top: 5px; color: green; font-size: 14px;">
                                            ✅ Video sudah ada:
                                            <?php echo htmlspecialchars(basename($highlight_data['video_product2'])); ?>
                                            <br>
                                            <a href="<?php echo htmlspecialchars($highlight_data['video_product2']); ?>"
                                                target="_blank" style="color: #2196F3;">Lihat Video</a>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Video Product 3 -->
                                <div class="input-form-edit">
                                    <label for="video_product3">Video Product 3</label>
                                    <input type="file" id="video_product3" name="video_product3" accept="video/*" />
                                    <?php if (!empty($highlight_data['video_product3'])): ?>
                                        <div style="margin-top: 5px; color: green; font-size: 14px;">
                                            ✅ Video sudah ada:
                                            <?php echo htmlspecialchars(basename($highlight_data['video_product3'])); ?>
                                            <br>
                                            <a href="<?php echo htmlspecialchars($highlight_data['video_product3']); ?>"
                                                target="_blank" style="color: #2196F3;">Lihat Video</a>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Paragraf -->
                                <div class="text-area-edit">
                                    <textarea id="vp_paragraf" name="vp_paragraf"
                                        placeholder="Masukan Paragraf . . ."><?php echo isset($highlight_data['vp_paragraf']) ? htmlspecialchars($highlight_data['vp_paragraf']) : ''; ?></textarea>
                                </div>

                                <button type="submit">Konfirmasi Edit Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- DB CONNECTION FOOTER -->
                <?php
                include 'db_connection.php';

                // Ambil data dari tb_footer
                $sql = "SELECT * FROM tb_footer LIMIT 1";
                $result = $conn->query($sql);
                $footer_data = $result->num_rows > 0 ? $result->fetch_assoc() : [];
                $conn->close();
                ?>
                <!-- DB CONNECTION FOOTER -->
                <div class="admin-home-page-content">
                    <div class="admin-home-page-left">
                        <img src="./images/footer-admin-edit.PNG" alt="" />
                    </div>
                    <div class="admin-home-page-right">
                        <div class="admin-home-page-formedit">
                            <div class="form-edit-title">
                                <h4>Edit Footer</h4>
                            </div>
                            <form id="formEditFooter" class="form-edit-home">
                                <!-- Social Media Links -->
                                <div class="input-form-edit">
                                    <label for="footer_facebook">Facebook</label>
                                    <input type="text" id="footer_facebook" name="footer_facebook"
                                        placeholder="Link Facebook (ex: https://www.facebook.com/username) . . ."
                                        value="<?php echo isset($footer_data['footer_facebook']) ? htmlspecialchars($footer_data['footer_facebook']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_instagram">Instagram</label>
                                    <input type="text" id="footer_instagram" name="footer_instagram"
                                        placeholder="Link Instagram (ex: https://www.instagram.com/username) . . ."
                                        value="<?php echo isset($footer_data['footer_instagram']) ? htmlspecialchars($footer_data['footer_instagram']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_tiktok">Tiktok</label>
                                    <input type="text" id="footer_tiktok" name="footer_tiktok"
                                        placeholder="Link Tiktok (ex: https://www.tiktok.com/@username) . . ."
                                        value="<?php echo isset($footer_data['footer_tiktok']) ? htmlspecialchars($footer_data['footer_tiktok']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_youtube">Youtube</label>
                                    <input type="text" id="footer_youtube" name="footer_youtube"
                                        placeholder="Link Youtube (ex: https://www.youtube.com/channel/ID) . . ."
                                        value="<?php echo isset($footer_data['footer_youtube']) ? htmlspecialchars($footer_data['footer_youtube']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_twitter">Twitter</label>
                                    <input type="text" id="footer_twitter" name="footer_twitter"
                                        placeholder="Link Twitter (ex: https://www.twitter.com/username) . . ."
                                        value="<?php echo isset($footer_data['footer_twitter']) ? htmlspecialchars($footer_data['footer_twitter']) : ''; ?>" />
                                </div>

                                <!-- Produk Items -->
                                <div class="input-form-edit">
                                    <label for="footer_itemproduk1">Item Produk 1</label>
                                    <input type="text" id="footer_itemproduk1" name="footer_itemproduk1"
                                        placeholder="Isi Nama Produk . . ."
                                        value="<?php echo isset($footer_data['footer_itemproduk1']) ? htmlspecialchars($footer_data['footer_itemproduk1']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_itemproduk2">Item Produk 2</label>
                                    <input type="text" id="footer_itemproduk2" name="footer_itemproduk2"
                                        placeholder="Isi Nama Produk . . ."
                                        value="<?php echo isset($footer_data['footer_itemproduk2']) ? htmlspecialchars($footer_data['footer_itemproduk2']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_itemproduk3">Item Produk 3</label>
                                    <input type="text" id="footer_itemproduk3" name="footer_itemproduk3"
                                        placeholder="Isi Nama Produk . . ."
                                        value="<?php echo isset($footer_data['footer_itemproduk3']) ? htmlspecialchars($footer_data['footer_itemproduk3']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_itemproduk4">Item Produk 4</label>
                                    <input type="text" id="footer_itemproduk4" name="footer_itemproduk4"
                                        placeholder="Isi Nama Produk . . ."
                                        value="<?php echo isset($footer_data['footer_itemproduk4']) ? htmlspecialchars($footer_data['footer_itemproduk4']) : ''; ?>" />
                                </div>

                                <!-- Dealer Items -->
                                <div class="input-form-edit">
                                    <label for="footer_itemdealer1">Item Dealer 1</label>
                                    <input type="text" id="footer_itemdealer1" name="footer_itemdealer1"
                                        placeholder="Isi Nama Dealer . . ."
                                        value="<?php echo isset($footer_data['footer_itemdealer1']) ? htmlspecialchars($footer_data['footer_itemdealer1']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_itemdealer2">Item Dealer 2</label>
                                    <input type="text" id="footer_itemdealer2" name="footer_itemdealer2"
                                        placeholder="Isi Nama Dealer . . ."
                                        value="<?php echo isset($footer_data['footer_itemdealer2']) ? htmlspecialchars($footer_data['footer_itemdealer2']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_itemdealer3">Item Dealer 3</label>
                                    <input type="text" id="footer_itemdealer3" name="footer_itemdealer3"
                                        placeholder="Isi Nama Dealer . . ."
                                        value="<?php echo isset($footer_data['footer_itemdealer3']) ? htmlspecialchars($footer_data['footer_itemdealer3']) : ''; ?>" />
                                </div>
                                <div class="input-form-edit">
                                    <label for="footer_itemdealer4">Item Dealer 4</label>
                                    <input type="text" id="footer_itemdealer4" name="footer_itemdealer4"
                                        placeholder="Isi Nama Dealer . . ."
                                        value="<?php echo isset($footer_data['footer_itemdealer4']) ? htmlspecialchars($footer_data['footer_itemdealer4']) : ''; ?>" />
                                </div>

                                <!-- Paragraf -->
                                <div class="text-area-edit">
                                    <textarea id="footer_paragraf" name="footer_paragraf"
                                        placeholder="Masukan Paragraf Footer. . ."><?php echo isset($footer_data['footer_paragraf']) ? htmlspecialchars($footer_data['footer_paragraf']) : ''; ?></textarea>
                                </div>

                                <button type="submit">Konfirmasi Edit Data</button>
                            </form>
                        </div>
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

    <!-- SCRIPT FOOTER -->

    <script>
        document.getElementById('formEditFooter').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi Social Media Links
            const socialFields = [
                'footer_facebook', 'footer_instagram', 'footer_tiktok',
                'footer_youtube', 'footer_twitter'
            ];

            for (const field of socialFields) {
                const input = document.getElementById(field);
                const value = input.value.trim();

                if (value === '') {
                    alert(field.replace('footer_', '').replace('_', ' ') + ' tidak boleh kosong!');
                    input.focus();
                    return;
                }

                // Validasi format URL
                if (!isValidUrl(value)) {
                    alert(field.replace('footer_', '').replace('_', ' ') + ' harus berupa URL yang valid!');
                    input.focus();
                    return;
                }
            }

            // Validasi Item Produk & Dealer
            const itemFields = [
                'footer_itemproduk1', 'footer_itemproduk2', 'footer_itemproduk3', 'footer_itemproduk4',
                'footer_itemdealer1', 'footer_itemdealer2', 'footer_itemdealer3', 'footer_itemdealer4'
            ];

            for (const field of itemFields) {
                const input = document.getElementById(field);
                const value = input.value.trim();

                if (value === '') {
                    alert(field.replace('footer_', '').replace('_', ' ') + ' tidak boleh kosong!');
                    input.focus();
                    return;
                }

                // Validasi maksimal 25 kata
                const wordCount = value.split(/\s+/).filter(word => word.length > 0).length;
                if (wordCount > 25) {
                    alert(field.replace('footer_', '').replace('_', ' ') + ' tidak boleh lebih dari 25 kata!');
                    input.focus();
                    return;
                }
            }

            // Validasi Paragraf
            const paragraf = document.getElementById('footer_paragraf').value.trim();
            if (paragraf === '') {
                alert('Paragraf footer tidak boleh kosong!');
                return;
            }

            const paragrafWordCount = paragraf.split(/\s+/).filter(word => word.length > 0).length;
            if (paragrafWordCount <= 10) {
                alert('Paragraf footer harus lebih dari 10 kata!');
                return;
            }

            // Konfirmasi perubahan
            if (confirm('Apakah Anda yakin ingin mengubah data footer ini?')) {
                // Kirim data via AJAX
                const formData = new FormData(this);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'update-footer.php', true);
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

        // Function validasi URL
        function isValidUrl(string) {
            try {
                new URL(string);
                return true;
            } catch (_) {
                return false;
            }
        }
    </script>

    <!-- SCRIPT FOOTER -->


    <!-- SCRIPT HIGHLIGHTED PRODUCET -->

    <script>
        document.getElementById('formEditHighlight').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi paragraf
            const paragraf = document.getElementById('vp_paragraf').value.trim();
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
            const videoInputs = ['video_product1', 'video_product2', 'video_product3'];
            const allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];
            let hasInvalidFile = false;

            for (const inputId of videoInputs) {
                const fileInput = document.getElementById(inputId);
                const file = fileInput.files[0];

                if (file) {
                    // Validasi tipe file video
                    if (!allowedVideoTypes.includes(file.type)) {
                        alert('File ' + inputId + ' harus berupa video (MP4, WebM, atau OGG)!');
                        hasInvalidFile = true;
                        break;
                    }

                    // Validasi ukuran file (max 50MB)
                    if (file.size > 50 * 1024 * 1024) {
                        alert('File ' + inputId + ' terlalu besar! Maksimal 50MB.');
                        hasInvalidFile = true;
                        break;
                    }
                }
            }

            if (hasInvalidFile) {
                return;
            }

            // Konfirmasi perubahan
            if (confirm('Apakah Anda yakin ingin mengubah data highlighted product ini?')) {
                // Kirim data via AJAX dengan FormData
                const formData = new FormData(this);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'update-highlighted.php', true);

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status === 200) {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                if (response.success) {
                                    alert('✅ ' + "Data Sukses Berubah");
                                } else {
                                    alert('❌ ' + "Data Gagal Berubah");
                                }
                            } catch (e) {
                                alert('❌ Error: Response tidak valid dari server');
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

    <!-- SCRIPT HIGHLIGHTED PRODUCET -->



    <!-- SCRIPT PARAGRAF EDIT -->
    <script>
        // Function untuk handle form submission
        function handleFormSubmit(formId, fieldName) {
            document.getElementById(formId).addEventListener('submit', function(e) {
                e.preventDefault();

                const textarea = document.getElementById(fieldName);
                const text = textarea.value.trim();

                // Validasi: tidak boleh kosong
                if (text === '') {
                    alert('Paragraf tidak boleh kosong!');
                    return;
                }

                // Validasi: minimal 10 kata
                const wordCount = text.split(/\s+/).filter(word => word.length > 0).length;
                if (wordCount < 10) {
                    alert('Paragraf harus minimal 10 kata!');
                    return;
                }

                // Konfirmasi perubahan
                if (confirm('Apakah Anda yakin ingin mengubah paragraf ini?')) {
                    // Kirim data via AJAX
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', 'update-admin-pg.php', true);
                    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4) {
                            if (xhr.status === 200) {
                                const response = JSON.parse(xhr.responseText);
                                if (response.success) {
                                    alert('✅ ' + "Data Berhasil Dirubah");
                                } else {
                                    alert('❌ ' + "Data Gagal Dirubah");
                                }
                            } else {
                                alert('❌ Terjadi kesalahan pada server.');
                            }
                        }
                    };

                    xhr.send(fieldName + '=' + encodeURIComponent(text));
                }
            });
        }

        // Inisialisasi ketiga form
        handleFormSubmit('formEditLanding', 'p_landingpage');
        handleFormSubmit('formEditOurProduct', 'p_ourproduct');
        handleFormSubmit('formEditHomeReview', 'p_homereview');
    </script>
    <!-- SCRIPT PARAGRAF EDIT -->


    <!-- SCRIPT OUR PRODUCT EDIT -->
    <script>
        document.getElementById('formEditProduk').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validasi semua field text
            const textFields = [
                'nama_produk', 'tipe_produk', 'driver_produk', 'frekuensi_respons',
                'impedansi_produk', 'sensitivitas_produk', 'konektor_produk', 'panjang_kabel_produk'
            ];

            for (const field of textFields) {
                const input = document.getElementById(field);
                const value = input.value.trim();

                if (value === '') {
                    alert(field.replace(/_/g, ' ') + ' tidak boleh kosong!');
                    input.focus();
                    return;
                }

                // Validasi maksimal 20 kata
                const wordCount = value.split(/\s+/).filter(word => word.length > 0).length;
                if (wordCount > 20) {
                    alert(field.replace(/_/g, ' ') + ' tidak boleh lebih dari 20 kata!');
                    input.focus();
                    return;
                }
            }

            // Validasi paragraf_produk
            const paragraf = document.getElementById('paragraf_produk').value.trim();
            if (paragraf === '') {
                alert('Paragraf produk tidak boleh kosong!');
                return;
            }

            const paragrafWordCount = paragraf.split(/\s+/).filter(word => word.length > 0).length;
            if (paragrafWordCount <= 10) {
                alert('Paragraf produk harus lebih dari 10 kata!');
                return;
            }

            // Validasi file upload
            const fileInput = document.getElementById('foto_produk');
            const file = fileInput.files[0];

            if (file) {
                const allowedExtensions = ['jpg', 'jpeg', 'png'];
                const fileExtension = file.name.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(fileExtension)) {
                    alert('File harus berupa JPG atau PNG!');
                    return;
                }
            }

            // Konfirmasi perubahan
            if (confirm('Apakah Anda yakin ingin mengubah data produk ini?')) {
                // Kirim data via AJAX dengan FormData
                const formData = new FormData(this);

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'update-produk-thumbnail.php', true);

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        if (xhr.status === 200) {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                alert('✅ ' + "Data Berhasil Dirubah");
                            } else {
                                alert('❌ ' + "Data Gagal Berubah");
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
    <!-- SCRIPT OUR PRODUCT EDIT -->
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