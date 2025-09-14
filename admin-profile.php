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
                <a href="#">
                    <ion-icon name="person-circle-outline"></ion-icon>
                </a>
                <div class="admin-user-name">
                    <h3>Dolphin Admin</h3>
                    <p>Admin</p>
                </div>
            </div>
        </div>
    </header>
    <!-- Navigation Bar -->
    <?php
    include 'db_connection.php';

    // Ambil data admin pertama dari tabel
    $query = "SELECT * FROM tb_admin LIMIT 1";
    $result = mysqli_query($conn, $query);
    $admin = mysqli_fetch_assoc($result);
    ?>
    <!doctype html>
    <html lang="id">

    <head>
        <meta charset="utf-8">
        <title>Admin Profile</title>
    </head>

    <body>
        <div class="hero-page" id="admin-pagess">
            <div class="profile-form">
                <div class="profile-form-title">
                    <h3>Profile Admin</h3>
                </div>
                <div class="profile-form-nama">
                    <h4>Username Admin :</h4>
                    <h4><?php echo htmlspecialchars($admin['username_admin']); ?></h4>
                </div>
                <div class="profile-form-pass">
                    <h4>Password Admin :</h4>
                    <div class="password-container">
                        <!-- Awalnya tampilkan bullet -->
                        <span id="admin-password">••••••••••••</span>
                        <span class="toggle-password" id="toggle-password">
                            👁️
                        </span>
                    </div>
                </div>
                <div class="profile-form-change-pass">
                    <h4>Ganti Password :</h4>
                    <form id="changePasswordForm">
                        <input type="password" id="newPassword" name="newPassword" placeholder="Password baru" required>
                        <input type="password" id="confirmPassword" name="confirmPassword"
                            placeholder="Konfirmasi password" required>
                        <button type="submit">Update</button>
                    </form>
                    <div id="changePassMessage"></div>
                </div>
                <div class="profile-form-logout">
                    <a href="logout.php">
                        <ion-icon name="log-out-outline"></ion-icon>Log Out
                    </a>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <!-- copyright -->
        <div class="copyright-container">
            <div class="copyright-text">
                &copy; <span class="copyright-year">2025</span>
                dolphindaw. All rights reserved.
            </div>
        </div>
        <!-- copyright -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const togglePassword = document.getElementById("toggle-password");
                const passwordElement = document.getElementById("admin-password");
                const realPassword = "<?php echo htmlspecialchars($admin['password_enc']); ?>";
                let isPasswordVisible = false;

                togglePassword.addEventListener("click", function() {
                    if (!isPasswordVisible) {
                        passwordElement.textContent = realPassword;
                    } else {
                        passwordElement.textContent = "••••••••••••";
                    }
                    isPasswordVisible = !isPasswordVisible;
                });

                // === AJAX untuk ganti password ===
                const form = document.getElementById("changePasswordForm");
                form.addEventListener("submit", function(e) {
                    e.preventDefault();

                    const newPassword = document.getElementById("newPassword").value;
                    const confirmPassword = document.getElementById("confirmPassword").value;
                    const msgDiv = document.getElementById("changePassMessage");

                    if (newPassword !== confirmPassword) {
                        msgDiv.textContent = "Password dan konfirmasi tidak sama!";
                        msgDiv.style.color = "red";
                        return;
                    }

                    const formData = new FormData(form);

                    fetch("update_password.php", {
                            method: "POST",
                            body: formData
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                msgDiv.textContent = "Password berhasil diupdate!";
                                msgDiv.style.color = "green";
                                form.reset();
                            } else {
                                msgDiv.textContent = data.message;
                                msgDiv.style.color = "red";
                            }
                        })
                        .catch(err => console.error(err));
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const togglePassword = document.getElementById("toggle-password");
                const passwordElement = document.getElementById("admin-password");
                const realPassword = "<?php echo htmlspecialchars($admin['password_enc']); ?>"; // ini HASH bcrypt
                let isPasswordVisible = false;

                togglePassword.addEventListener("click", function() {
                    if (!isPasswordVisible) {
                        passwordElement.textContent = realPassword; // tampilkan hash
                    } else {
                        passwordElement.textContent = "••••••••••••"; // sembunyikan
                    }
                    isPasswordVisible = !isPasswordVisible;
                });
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
            /* === Style khusus ganti password === */
            .profile-form-change-pass {
                margin-top: 20px;
                padding: 16px;
                /* background: #1e293b; */
                /* warna abu gelap */
                border-radius: 10px;
                /* border: 1px solid #334155; */
                max-width: 320px;
            }

            .profile-form-change-pass h4 {
                margin-bottom: 12px;
                font-size: 16px;
                font-weight: 600;
                color: #f1f5f9;
            }

            .profile-form-change-pass form {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .profile-form-change-pass input[type="password"] {
                padding: 10px;
                border-radius: 8px;
                border: 1px solid #475569;
                background: #0f172a;
                color: #f8fafc;
                font-size: 14px;
                outline: none;
                transition: border-color 0.2s;
            }

            .profile-form-change-pass input[type="password"]:focus {
                border-color: #06b6d4;
                box-shadow: 0 0 0 2px rgba(6, 182, 212, 0.2);
            }

            .profile-form-change-pass button {
                padding: 10px;
                border: none;
                border-radius: 8px;
                background: #06b6d4;
                color: #0f172a;
                font-weight: 600;
                cursor: pointer;
                transition: background 0.2s;
            }

            .profile-form-change-pass button:hover {
                background: #0891b2;
            }

            #changePassMessage {
                margin-top: 6px;
                font-size: 14px;
                min-height: 18px;
            }
        </style>
    </body>

    </html>