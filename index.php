<?php

session_start();

// Handle MySQL errors manually (PHP 8.1+ throws exceptions by default)
mysqli_report(MYSQLI_REPORT_OFF);

$error = array();

$data = array(
    "nama" => "",
    "no_matrik" => "",
    "posisi" => "",
    "no_tel" => ""
);

$show = isset($_GET['show']) ? $_GET['show'] : "";

// SESSION
if ($show == "session") {

    if (isset($_SESSION['data_vb'])) {
        $data = $_SESSION['data_vb'];
    }

}

// COOKIES
if ($show == "cookies") {

    $cookie_names = array("nama", "no_matrik", "posisi", "no_tel");

    foreach ($cookie_names as $field) {

        if (isset($_COOKIE["vb_" . $field])) {
            $data[$field] = $_COOKIE["vb_" . $field];
        }

    }

}

// MYSQL
if ($show == "mysql") {

    $conn = new mysqli("localhost", "root", "", "borangpermohonan_volleyball");

    if ($conn->connect_error) {

        $error['db'] = "Sambungan ke pangkalan data gagal.";

    } else {

        $conn->set_charset("utf8mb4");

        $result = $conn->query(
            "SELECT nama, no_matrik, posisi, no_tel
             FROM permohonan_volleyball
             ORDER BY id DESC LIMIT 1"
        );

        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }

        $conn->close();

    }

}

// Previous input (after failed validation / failed save)
if (isset($_SESSION['lama'])) {
    $data = $_SESSION['lama'];
    unset($_SESSION['lama']);
}

// Error messages from proses.php
if (isset($_SESSION['error'])) {
    $error = array_merge($error, $_SESSION['error']);
    unset($_SESSION['error']);
}

require 'borang.view.php';