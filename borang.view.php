<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Volleyball</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Three Buttons -->
    <div class="text-end mb-3">

        <a href="index.php?show=session"
        class="btn btn-primary btn-sm">
            Session
        </a>

        <a href="index.php?show=cookies"
        class="btn btn-success btn-sm">
            Cookies
        </a>

        <a href="index.php?show=mysql"
        class="btn btn-warning btn-sm">
            MySQL
        </a>

    </div>

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <!-- Form Title -->
                <div class="card-header bg-primary text-white text-center">

                    <h3>Borang Permohonan Volleyball</h3>

                </div>

                <div class="card-body">

                    <form action="proses.php" method="POST">

                        <h5 class="mb-3">
                            Butiran Pemain
                        </h5>

                        <!-- Nama Penuh Pemain -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama Penuh Pemain
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                            name="name"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['name']); ?>">

                            <?php if (isset($error['name'])) { ?>

                                <div class="text-danger small">
                                    <?php echo $error['name']; ?>
                                </div>

                            <?php } ?>

                        </div>

                        <!-- No Matriks -->
                        <div class="mb-3">

                            <label class="form-label">
                                No Matriks
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                            name="matric_no"
                            class="form-control"
                            value="<?php echo htmlspecialchars($data['matric_no']); ?>">

                            <?php if (isset($error['matric_no'])) { ?>

                                <div class="text-danger small">
                                    <?php echo $error['matric_no']; ?>
                                </div>

                            <?php } ?>

                        </div>

                        <!-- Posisi Pilihan -->
                        <div class="mb-3">

                            <label class="form-label">
                                Posisi Pilihan
                                <span class="text-danger">*</span>
                            </label>

                            <select name="position" class="form-select">

                                <option value="">-- Pilih Posisi --</option>

                                <?php
                                $positions = array(
                                    "Spiker",
                                    "Setter",
                                    "Libero",
                                    "Blocker Tengah",
                                    "Opposite"
                                );

                                foreach ($positions as $pos) {
                                    $selected = ($data['position'] == $pos) ? "selected" : "";
                                    echo "<option value=\"" . htmlspecialchars($pos) . "\" $selected>"
                                        . htmlspecialchars($pos) . "</option>";
                                }
                                ?>

                            </select>

                            <?php if (isset($error['position'])) { ?>

                                <div class="text-danger small">
                                    <?php echo $error['position']; ?>
                                </div>

                            <?php } ?>

                        </div>

                        <!-- No Telefon -->
                        <div class="mb-3">

                            <label class="form-label">
                                No Telefon
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                            name="phone"
                            class="form-control"
                            maxlength="11"
                            placeholder="cth: 0123456789"
                            value="<?php echo htmlspecialchars($data['phone']); ?>">

                            <?php if (isset($error['phone'])) { ?>

                                <div class="text-danger small">
                                    <?php echo $error['phone']; ?>
                                </div>

                            <?php } ?>

                        </div>

                        <!-- Submit Button -->
                        <div class="text-center">

                            <button type="submit"
                            name="submit"
                            class="btn btn-primary">
                                Submit
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
