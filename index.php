<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "bolatampar_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Available playing positions
$senarai_posisi = [
    'Setter',
    'Outside Hitter',
    'Opposite Hitter',
    'Middle Blocker',
    'Libero'
];

// Determine data source
$sumber = $_GET['sumber'] ?? 'session';

$data = [
    'nama' => '',
    'posisi' => '',
    'no_matrik' => '',
    'no_telefon' => ''
];

// Get errors and previous input
$errors = $_SESSION['errors'] ?? [];

if (!empty($errors) && isset($_SESSION['input_ralat'])) {

    $data = $_SESSION['input_ralat'];

} else {

    // Display data based on selected source
    if ($sumber === 'session' && isset($_SESSION['pendaftaran_bola_tampar'])) {

        $data = $_SESSION['pendaftaran_bola_tampar'];

    } elseif ($sumber === 'cookies' && isset($_COOKIE['pendaftaran_bola_tampar'])) {

        $data = json_decode($_COOKIE['pendaftaran_bola_tampar'], true) ?? $data;

    } elseif ($sumber === 'mysql') {

        // Only ONE record exists in the table
        $res = mysqli_query($conn,
            "SELECT * FROM pendaftaran_bola_tampar ORDER BY id ASC LIMIT 1"
        );

        if ($row = mysqli_fetch_assoc($res)) {
            $data = $row;
        }
    }
}

// Clear errors after reading
unset($_SESSION['errors'], $_SESSION['input_ralat']);

// Load interface
require 'borang.view.php';
?>
