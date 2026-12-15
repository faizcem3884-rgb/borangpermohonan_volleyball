<?php

session_start();

if (isset($_POST['submit'])) {

    // Allowed Positions
    $positions = array(
        "Spiker",
        "Setter",
        "Libero",
        "Blocker Tengah",
        "Opposite"
    );

    // Get Form Data
    $name = trim($_POST['name']);
    $matric_no = strtoupper(trim($_POST['matric_no']));
    $position = trim($_POST['position']);
    $phone = trim($_POST['phone']);

    // Store Form Data
    $data = array(
        "name" => $name,
        "matric_no" => $matric_no,
        "position" => $position,
        "phone" => $phone
    );

    // Validation
    $error = array();

    if ($name == "") {
        $error['name'] = "Sila isi nama penuh pemain.";
    }

    if ($matric_no == "") {
        $error['matric_no'] = "Sila isi nombor matriks.";
    } else if (!ctype_alnum($matric_no)) {
        $error['matric_no'] =
        "Nombor matriks hanya boleh mengandungi huruf dan angka.";
    }

    if ($position == "") {
        $error['position'] = "Sila pilih posisi pilihan.";
    } else if (!in_array($position, $positions)) {
        $error['position'] = "Posisi pilihan tidak sah.";
    }

    if ($phone == "") {
        $error['phone'] = "Sila isi nombor telefon.";
    } else if (!ctype_digit($phone)) {
        $error['phone'] =
        "Nombor telefon mestilah angka semata-mata.";
    } else if (strlen($phone) < 10 || strlen($phone) > 11) {
        $error['phone'] =
        "Nombor telefon mestilah 10 atau 11 digit.";
    }

    // If Validation Failed
    if (!empty($error)) {

        $_SESSION['errors'] = $error;
        $_SESSION['old_data'] = $data;

        header("Location: index.php");
        exit();

    }

    // Connect to MySQL
    $conn = new mysqli(
        "localhost",
        "root",
        "",
        "volleyball_db"
    );

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check Existing Data
    $check = $conn->query(
        "SELECT id FROM volleyball_application WHERE id = 1"
    );

    if ($check->num_rows > 0) {

        // UPDATE Existing Data
        $stmt = $conn->prepare(
            "UPDATE volleyball_application SET
            name = ?,
            matric_no = ?,
            position = ?,
            phone = ?
            WHERE id = 1"
        );

    } else {

        // INSERT New Data
        $stmt = $conn->prepare(
            "INSERT INTO volleyball_application
            (id, name, matric_no, position, phone)
            VALUES (1, ?, ?, ?, ?)"
        );

    }

    // Bind Data
    $stmt->bind_param(
        "ssss",
        $name,
        $matric_no,
        $position,
        $phone
    );

    // Execute Query
    if ($stmt->execute()) {

        // SESSION (Until Browser Session Ends)
        $_SESSION['form_data'] = $data;

        // COOKIES (1 Minute)
        $cookie_time = time() + 300;

        setcookie("name", $name, $cookie_time, "/");
        setcookie("matric_no", $matric_no, $cookie_time, "/");
        setcookie("position", $position, $cookie_time, "/");
        setcookie("phone", $phone, $cookie_time, "/");

        $stmt->close();
        $conn->close();

        // Return to index.php
        header("Location: index.php?show=session");
        exit();

    } else {

        $stmt->close();
        $conn->close();

        die("Application failed!");
    }

} else {

    header("Location: index.php");
    exit();

}

?>
