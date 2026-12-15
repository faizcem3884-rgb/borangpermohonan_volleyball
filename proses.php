<?php

session_start();

if (isset($_POST['submit'])) {

    $nama      = trim($_POST['nama'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $posisi    = trim($_POST['posisi'] ?? '');
    $no_tel    = trim($_POST['no_tel'] ?? '');

    $data = array(
        "nama" => $nama,
        "no_matrik" => $no_matrik,
        "posisi" => $posisi,
        "no_tel" => $no_tel
    );

    // Validation
    $error = array();

    $posisi_sah = array(
        "Setter",
        "Outside Hitter (Spiker)",
        "Middle Blocker",
        "Opposite Hitter",
        "Libero"
    );

    if ($nama == "") {
        $error['nama'] = "Sila isi nama penuh pemain.";
    }

    if ($no_matrik == "") {
        $error['no_matrik'] = "Sila isi nombor matrik.";
    }

    if ($posisi == "") {
        $error['posisi'] = "Sila pilih posisi permainan.";
    } elseif (!in_array($posisi, $posisi_sah, true)) {
        $error['posisi'] = "Posisi tidak sah.";
    }

    if ($no_tel == "") {
        $error['no_tel'] = "Sila isi nombor telefon.";
    }

    if (!empty($error)) {

        $_SESSION['error'] = $error;
        $_SESSION['lama'] = $data;

        header("Location: index.php");
        exit();

    }

    // Connect to MySQL
    $conn = new mysqli("localhost", "root", "", "borangpermohonan_volleyball");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    // Always INSERT
    $stmt = $conn->prepare(
        "INSERT INTO permohonan_volleyball
        (nama, no_matrik, posisi, no_tel)
        VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {

        $error_message = "SQL Error: " . $conn->error;

    } else {

        $stmt->bind_param("ssss", $nama, $no_matrik, $posisi, $no_tel);

        if ($stmt->execute()) {

            // SESSION (until session ends)
            $_SESSION['data_vb'] = $data;

            // COOKIES (1 HOUR)
            $cookie_time = time() + 3600;

            setcookie("vb_nama", $nama, $cookie_time, "/");
            setcookie("vb_no_matrik", $no_matrik, $cookie_time, "/");
            setcookie("vb_posisi", $posisi, $cookie_time, "/");
            setcookie("vb_no_tel", $no_tel, $cookie_time, "/");

            $stmt->close();
            $conn->close();

            header("Location: index.php?show=session");
            exit();

        } else {

            $error_message = "Application failed: " . $stmt->error;

        }

        $stmt->close();

    }

    $conn->close();

    ?>

    <!DOCTYPE html>
    <html lang="ms">

    <head>
        <meta charset="UTF-8">
        <title>Ralat Permohonan</title>
    </head>

    <body>

        <h2>Permohonan Gagal</h2>

        <p>
            <?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <a href="index.php">Kembali ke Borang</a>

    </body>

    </html>

    <?php

} else {

    header("Location: index.php");
    exit();

}

?>