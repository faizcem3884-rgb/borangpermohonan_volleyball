
<?php

session_start();

if (isset($_POST['submit'])) {

    // Get Form Data
    $nama = trim($_POST['nama'] ?? '');
    $no_matrik = trim($_POST['no_matrik'] ?? '');
    $posisi = trim($_POST['posisi'] ?? '');
    $no_tel = trim($_POST['no_tel'] ?? '');

    // Store Form Data
    $data = array(
        "nama" => $nama,
        "no_matrik" => $no_matrik,
        "posisi" => $posisi,
        "no_tel" => $no_tel
    );

    // Validation
    $error = array();

    if ($nama == "") {
        $error['nama'] = "Sila isi nama penuh pemain.";
    }

    if ($no_matrik == "") {
        $error['no_matrik'] = "Sila isi nombor matrik.";
    }

    if ($posisi == "") {
        $error['posisi'] = "Sila pilih posisi permainan.";
    }

    if ($no_tel == "") {
        $error['no_tel'] = "Sila isi nombor telefon.";
    }

    // If Validation Failed
    if (!empty($error)) {

        $_SESSION['error'] = $error;
        $_SESSION['lama'] = $data;

        header("Location: index.php");
        exit();

    }

    // Connect to MySQL
    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "borangpermohonan_volleyball"
    );

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    // INSERT New Data (Always INSERT)
    $stmt = $conn->prepare(
        "INSERT INTO permohonan_volleyball
        (nama, no_matrik, posisi, no_tel)
        VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {

        $error_message = "SQL Error: " . $conn->error;

    } else {

        // Bind Data
        $stmt->bind_param(
            "ssss",
            $nama,
            $no_matrik,
            $posisi,
            $no_tel
        );

        // Execute Query
        if ($stmt->execute()) {

            // SESSION (Until Session Ends)
            $_SESSION['data_vb'] = $data;

            // COOKIES (1 HOUR)
            $cookie_time = time() + 3600;

            setcookie("vb_nama", $nama, $cookie_time, "/");
            setcookie("vb_no_matrik", $no_matrik, $cookie_time, "/");
            setcookie("vb_posisi", $posisi, $cookie_time, "/");
            setcookie("vb_no_tel", $no_tel, $cookie_time, "/");

            $stmt->close();
            $conn->close();

            // Return to index.php
            header("Location: index.php?show=session");
            exit();

        } else {

            $error_message = "Application failed: " . $stmt->error;

        }

        $stmt->close();

    }

    $conn->close();

    // HTML Error Display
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
