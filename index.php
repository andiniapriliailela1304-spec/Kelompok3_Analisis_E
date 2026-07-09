<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Aset & Inventaris Barang</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container-fluid">

    <div class="row vh-100">

        <!-- ================= LEFT ================= -->

        <div class="col-lg-6 d-none d-lg-flex left-side">

            <div class="overlay"></div>

            <div class="left-content">

                <h2>Sistem Informasi</h2>

                <h1>Aset & Inventaris Barang</h1>

                <h4>Jurusan Sistem Informasi</h4>

                <p>Universitas Islam Negeri Alauddin Makassar</p>

                <div class="fitur">

                    <div><i class="bi bi-box-seam"></i> Inventaris Barang</div>

                    <div><i class="bi bi-laptop"></i> Peminjaman Barang</div>

                    <div><i class="bi bi-tools"></i> Maintenance Barang</div>

                    <div><i class="bi bi-clipboard-data"></i> Monitoring Aset</div>

                </div>

            </div>

        </div>

        <!-- ================= RIGHT ================= -->

        <div class="col-lg-6 right-side">

            <div class="login-card">

                <h2>Selamat Datang 👋</h2>

                <p>Silakan login untuk masuk ke sistem.</p>

                <form action="auth/proses_login.php" method="POST">

                    <!-- ROLE -->

                    <div class="role-selector mb-4">

                        <button
                            type="button"
                            class="role-btn active"
                            id="btnMahasiswa"
                            onclick="pilihRole('mahasiswa')">

                            <i class="bi bi-mortarboard-fill"></i>
                            Mahasiswa

                        </button>

                        <button
                            type="button"
                            class="role-btn"
                            id="btnAdmin"
                            onclick="pilihRole('admin')">

                            <i class="bi bi-person-workspace"></i>
                            Admin

                        </button>

                        <input
                            type="hidden"
                            name="role"
                            id="role"
                            value="mahasiswa">

                    </div>

                    <!-- USERNAME -->

                    <div class="mb-3">

                        <label class="form-label">Username</label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan Username"
                                required>

                        </div>

                    </div>

                    <!-- PASSWORD -->

                    <div class="mb-4">

                        <label class="form-label">Password</label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan Password"
                                required>

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword()">

                                <i class="bi bi-eye" id="iconPassword"></i>

                            </button>

                        </div>

                    </div>

                    <!-- BUTTON LOGIN -->

                    <button type="submit" class="btn btn-login">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Login

                    </button>

                </form>

                <hr>

                <div class="footer-login">

                    © 2026 <br>

                    Sistem Informasi Aset & Inventaris Barang

                    <br>

                    Jurusan Sistem Informasi

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Javascript -->

<script src="assets/js/script.js"></script>

</body>

</html>