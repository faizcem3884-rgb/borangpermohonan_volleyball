<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "bolatampar_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get form information
$nama = trim($_POST['nama'] ?? '');
$posisi = $_POST['posisi'] ?? '';
$no_matrik = trim($_POST['no_matrik'] ?? '');
$no_telefon = trim($_POST['no_telefon'] ?? '');

// Allowed positions (prevents tampered values)
$senarai_posisi = ['Setter', 'Outside Hitter', 'Opposite Hitter', 'Middle Blocker', 'Libero'];

// Store information in an array
$data = [
    'nama' => $nama,
    'posisi' => $posisi,
    'no_matrik' => $no_matrik,
    'no_telefon' => $no_telefon
];

// Validate form
$errors = [];

if ($nama == '') {
    $errors['nama'] = "Player name is required.";
}

if ($posisi == '' || !in_array($posisi, $senarai_posisi, true)) {
    $errors['posisi'] = "Please select a playing position.";
}

if ($no_matrik == '') {
    $errors['no_matrik'] = "Matric number is required.";
}

// Phone: ignore spaces and dashes, expect Malaysian mobile format (e.g. 012-3456789)
$telefon_bersih = preg_replace('/[\s\-]/', '', $no_telefon);

if ($no_telefon == '') {
    $errors['no_telefon'] = "Phone number is required.";
} elseif (!preg_match('/^01\d{8,9}$/', $telefon_bersih)) {
    $errors['no_telefon'] = "Enter a valid phone number (e.g. 012-3456789).";
}

// If validation fails
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['input_ralat'] = $data;

    header("Location: index.php");
    exit();
}

// Save data into Session
$_SESSION['pendaftaran_bola_tampar'] = $data;

// Save data into Cookies (maximum 5 minutes)
setcookie(
    'pendaftaran_bola_tampar',
    json_encode($data),
    time() + 300,
    '/'
);

// Check whether any record already exists (only ONE record allowed)
$result = mysqli_query($conn,
    "SELECT id FROM pendaftaran_bola_tampar ORDER BY id ASC LIMIT 1"
);
$row = mysqli_fetch_assoc($result);

if ($row) {

    // UPDATE the single existing record
    $stmt = mysqli_prepare($conn,
        "UPDATE pendaftaran_bola_tampar
        SET nama = ?, posisi = ?, no_matrik = ?, no_telefon = ?
        WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",
        $nama,
        $posisi,
        $no_matrik,
        $no_telefon,
        $row['id']
    );

} else {

    // No record yet, INSERT the first one
    $stmt = mysqli_prepare($conn,
        "INSERT INTO pendaftaran_bola_tampar
        (nama, posisi, no_matrik, no_telefon)
        VALUES (?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $nama,
        $posisi,
        $no_matrik,
        $no_telefon
    );
}

// Execute MySQL query
mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Redirect to success page
header("Location: index.php?sumber=session&success=1");
exit();
?>
