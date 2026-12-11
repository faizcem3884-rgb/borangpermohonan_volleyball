
<?php
session_start();

// Sambungan ke pangkalan data
$conn = new mysqli("localhost", "root", "", "borangpermohonan_volleyball");

if ($conn->connect_error) {
    die("Sambungan gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$mesej_berjaya = "";
$result = null;

// 1. PROSES SIMPAN DATA JIKA BORANG DIHANTAR (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST['nama'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $posisi = trim($_POST['posisi'] ?? '');
    $no_tel = trim($_POST['no_tel'] ?? '');

    $error = [];

    // VALIDASI BORANG
    if (empty($nama)) {
        $error['nama'] = "Sila masukkan nama penuh pemain.";
    }

    if (empty($no_matrik)) {
        $error['no_matrik'] = "Sila masukkan nombor matrik anda.";
    }

    if (empty($posisi)) {
        $error['posisi'] = "Sila pilih posisi permainan.";
    }

    if (empty($no_tel)) {
        $error['no_tel'] = "Sila masukkan nombor telefon anda.";
    }

    // Jika ada ralat, patah balik ke index.php
    if (!empty($error)) {

        $_SESSION['error'] = $error;

        $_SESSION['lama'] = [
            'nama' => $nama,
            'no_matrik' => $no_matrik,
            'posisi' => $posisi,
            'no_tel' => $no_tel
        ];

        header("Location: index.php");
        exit();
    }

    // 2. SIMPAN DALAM SESSION
    $_SESSION['data_vb'] = [
        'nama' => $nama,
        'no_matrik' => $no_matrik,
        'posisi' => $posisi,
        'no_tel' => $no_tel
    ];

    // 3. SIMPAN DALAM COOKIES (1 JAM)
    setcookie("vb_nama", $nama, time() + 3600, "/");
    setcookie("vb_matrik", $no_matrik, time() + 3600, "/");
    setcookie("vb_posisi", $posisi, time() + 3600, "/");
    setcookie("vb_tel", $no_tel, time() + 3600, "/");

    // Kemaskini cookies untuk paparan semasa
    $_COOKIE['vb_nama'] = $nama;
    $_COOKIE['vb_matrik'] = $no_matrik;
    $_COOKIE['vb_posisi'] = $posisi;
    $_COOKIE['vb_tel'] = $no_tel;

    // 4. SIMPAN DALAM MYSQL
    $stmt = $conn->prepare(
        "INSERT INTO permohonan_volleyball
        (nama, no_matrik, posisi, no_tel)
        VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Ralat SQL: " . $conn->error);
    }

    $stmt->bind_param("ssss", $nama, $no_matrik, $posisi, $no_tel);

    if ($stmt->execute()) {

        $mesej_berjaya = "Permohonan Volleyball berjaya disimpan ke dalam Session, Cookies & MySQL!";

    } else {

        $mesej_berjaya = "Ralat menyimpan data: " . htmlspecialchars($stmt->error);

    }

    $stmt->close();

    $jenis = 'mysql';

} else {

    $jenis = $_GET['jenis'] ?? 'session';

    // Hadkan pilihan paparan
    if (!in_array($jenis, ['session', 'cookies', 'mysql'], true)) {
        $jenis = 'session';
    }
}

// 5. AMBIL DATA MYSQL JIKA PAPARAN MYSQL DIPILIH
if ($jenis == 'mysql') {

    $result = $conn->query(
        "SELECT * FROM permohonan_volleyball ORDER BY id DESC"
    );

}

// Tutup sambungan database
$conn->close();

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Paparan Data Permohonan Volleyball</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm mx-auto" style="max-width: 700px;">

        <div class="card-body p-4">

            <!-- Navigasi Atas -->
            <div class="d-flex justify-content-between align-items-center mb-3">

                <a href="index.php" class="btn btn-sm btn-secondary">
                    &larr; Kembali ke Borang
                </a>

                <div>
                    <a href="proses.php?jenis=session" class="text-decoration-none">[ Session ]</a>

                    <a href="proses.php?jenis=cookies" class="text-decoration-none">[ Cookies ]</a>

                    <a href="proses.php?jenis=mysql" class="text-decoration-none">[ MySQL ]</a>
                </div>

            </div>

            <!-- Mesej Berjaya -->
            <?php if ($mesej_berjaya): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($mesej_berjaya, ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php endif; ?>

            <h4 class="mb-3">

                Paparan Data Volleyball:

                <span class="badge bg-primary">
                    <?= strtoupper($jenis) ?>
                </span>

            </h4>

            <!-- PAPARAN SESSION -->
            <?php if ($jenis == 'session'): ?>

                <p class="text-muted small">
                    <em>Session: Data disimpan sementara sepanjang sesi pengguna.</em>
                </p>

                <?php if (isset($_SESSION['data_vb'])): ?>

                    <ul class="list-group">

                        <li class="list-group-item">
                            <strong>Nama Pemain:</strong>
                            <?= htmlspecialchars($_SESSION['data_vb']['nama'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                        <li class="list-group-item">
                            <strong>No. Matrik:</strong>
                            <?= htmlspecialchars($_SESSION['data_vb']['no_matrik'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                        <li class="list-group-item">
                            <strong>Posisi:</strong>
                            <?= htmlspecialchars($_SESSION['data_vb']['posisi'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                        <li class="list-group-item">
                            <strong>No. Telefon:</strong>
                            <?= htmlspecialchars($_SESSION['data_vb']['no_tel'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                    </ul>

                <?php else: ?>

                    <div class="alert alert-warning">
                        Tiada data dalam Session.
                    </div>

                <?php endif; ?>


            <!-- PAPARAN COOKIES -->
            <?php elseif ($jenis == 'cookies'): ?>

                <p class="text-muted small">
                    <em>Cookies: Data disimpan selama 1 jam.</em>
                </p>

                <?php if (isset($_COOKIE['vb_nama'])): ?>

                    <ul class="list-group">

                        <li class="list-group-item">
                            <strong>Nama Pemain:</strong>
                            <?= htmlspecialchars($_COOKIE['vb_nama'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                        <li class="list-group-item">
                            <strong>No. Matrik:</strong>
                            <?= htmlspecialchars($_COOKIE['vb_matrik'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                        <li class="list-group-item">
                            <strong>Posisi:</strong>
                            <?= htmlspecialchars($_COOKIE['vb_posisi'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                        <li class="list-group-item">
                            <strong>No. Telefon:</strong>
                            <?= htmlspecialchars($_COOKIE['vb_tel'], ENT_QUOTES, 'UTF-8') ?>
                        </li>

                    </ul>

                <?php else: ?>

                    <div class="alert alert-warning">
                        Tiada data dalam Cookies.
                    </div>

                <?php endif; ?>


            <!-- PAPARAN MYSQL -->
            <?php elseif ($jenis == 'mysql'): ?>

                <p class="text-muted small">
                    <em>MySQL: Data kekal disimpan dalam pangkalan data.</em>
                </p>

                <?php if ($result && $result->num_rows > 0): ?>

                    <table class="table table-bordered table-striped">

                        <thead class="table-dark">

                            <tr>
                                <th>Nama Pemain</th>
                                <th>No. Matrik</th>
                                <th>Posisi</th>
                                <th>No. Telefon</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($row = $result->fetch_assoc()): ?>

                                <tr>

                                    <td><?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8') ?></td>

                                    <td><?= htmlspecialchars($row['no_matrik'], ENT_QUOTES, 'UTF-8') ?></td>

                                    <td><?= htmlspecialchars($row['posisi'], ENT_QUOTES, 'UTF-8') ?></td>

                                    <td><?= htmlspecialchars($row['no_tel'], ENT_QUOTES, 'UTF-8') ?></td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                <?php else: ?>

                    <div class="alert alert-warning">
                        Tiada rekod permohonan volleyball dalam MySQL.
                    </div>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
