<?php

session_start();

mysqli_report(MYSQLI_REPORT_OFF);

if (!isset($_POST['submit'])) {
    header("Location: index.php");
    exit();
}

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

$conn = new mysqli("localhost", "root", "", "borangpermohonan_volleyball");

if ($conn->connect_error) {

    $_SESSION['error'] = array('db' => "Sambungan ke pangkalan data gagal.");
    $_SESSION['lama'] = $data;

    header("Location: index.php");
    exit();

}

$conn->set_charset("utf8mb4");

$id = null;

$cari = $conn->prepare("SELECT id FROM permohonan_volleyball WHERE no_matrik = ? LIMIT 1");

if ($cari) {
    $cari->bind_param("s", $no_matrik);
    $cari->execute();
    $cari->bind_result($id);
    $cari->fetch();
    $cari->close();
}

if ($id !== null) {

    $stmt = $conn->prepare(
        "UPDATE permohonan_volleyball
         SET nama = ?, posisi = ?, no_tel = ?
         WHERE id = ?"
    );

    if ($stmt) {
        $stmt->bind_param("sssi", $nama, $posisi, $no_tel, $id);
    }

} else {

    $stmt = $conn->prepare(
        "INSERT INTO permohonan_volleyball (nama, no_matrik, posisi, no_tel)
         VALUES (?, ?, ?, ?)"
    );

    if ($stmt) {
        $stmt->bind_param("ssss", $nama, $no_matrik, $posisi, $no_tel);
    }

}

if ($stmt && $stmt->execute()) {

    $stmt->close();
    $conn->close();

    $_SESSION['data_vb'] = $data;

    $cookie_time = time() + 300;

    setcookie("vb_nama", $nama, $cookie_time, "/");
    setcookie("vb_no_matrik", $no_matrik, $cookie_time, "/");
    setcookie("vb_posisi", $posisi, $cookie_time, "/");
    setcookie("vb_no_tel", $no_tel, $cookie_time, "/");

    header("Location: index.php?show=session");
    exit();

}

error_log("Permohonan volleyball gagal: " . ($stmt ? $stmt->error : $conn->error));

if ($stmt) {
    $stmt->close();
}
$conn->close();

$_SESSION['error'] = array('db' => "Permohonan gagal disimpan. Sila cuba lagi.");
$_SESSION['lama'] = $data;

header("Location: index.php");
exit();