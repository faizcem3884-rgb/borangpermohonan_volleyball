<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Volleyball</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 700px;
            margin: auto;
        }

        .navigation {
            text-align: right;
            margin-bottom: 20px;
        }

        .navigation a {
            display: inline-block;
            padding: 8px 12px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
            margin-left: 5px;
            font-size: 13px;
        }

        .session {
            background-color: #007bff;
        }

        .cookies {
            background-color: #28a745;
        }

        .mysql {
            background-color: #ffc107;
            color: black !important;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .card-header {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .card-header h3 {
            margin: 0;
        }

        .card-body {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .required {
            color: red;
        }

        .form-control {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #007bff;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn-submit {
            background-color: #007bff;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        .text-center {
            text-align: center;
        }

    </style>

</head>

<body>

<div class="container">

    <!-- Three Buttons -->
    <div class="navigation">

        <a href="index.php?show=session" class="session">
            Session
        </a>

        <a href="index.php?show=cookies" class="cookies">
            Cookies
        </a>

        <a href="index.php?show=mysql" class="mysql">
            MySQL
        </a>

    </div>

    <div class="card">

        <!-- Form Title -->
        <div class="card-header">

            <h3>Borang Permohonan Kelab / Pasukan Volleyball</h3>

        </div>

        <div class="card-body">

            <form action="proses.php" method="POST">

                <h4>
                    Butiran Permohonan Pemain
                </h4>

                <!-- Nama Pemain -->
                <div class="form-group">

                    <label class="form-label">
                        Nama Penuh Pemain
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                    name="nama"
                    class="form-control"
                    value="<?= htmlspecialchars($data['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required>

                    <?php if (isset($error['nama'])) { ?>

                        <div class="error">
                            <?= htmlspecialchars($error['nama'], ENT_QUOTES, 'UTF-8') ?>
                        </div>

                    <?php } ?>

                </div>

                <!-- No. Matrik -->
                <div class="form-group">

                    <label class="form-label">
                        No. Matrik
                        <span class="required">*</span>
                    </label>

                    <input type="text"
                    name="no_matrik"
                    class="form-control"
                    placeholder="Contoh: 18DDT22F1001"
                    value="<?= htmlspecialchars($data['no_matrik'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required>

                    <?php if (isset($error['no_matrik'])) { ?>

                        <div class="error">
                            <?= htmlspecialchars($error['no_matrik'], ENT_QUOTES, 'UTF-8') ?>
                        </div>

                    <?php } ?>

                </div>

                <!-- Posisi Pilihan -->
                <div class="form-group">

                    <label class="form-label">
                        Posisi Pilihan
                        <span class="required">*</span>
                    </label>

                    <select name="posisi" class="form-control" required>

                        <option value="">-- Sila Pilih Posisi --</option>

                        <option value="Setter"
                        <?= (($data['posisi'] ?? '') == 'Setter') ? 'selected' : '' ?>>
                            Setter
                        </option>

                        <option value="Outside Hitter (Spiker)"
                        <?= (($data['posisi'] ?? '') == 'Outside Hitter (Spiker)') ? 'selected' : '' ?>>
                            Outside Hitter (Spiker)
                        </option>

                        <option value="Middle Blocker"
                        <?= (($data['posisi'] ?? '') == 'Middle Blocker') ? 'selected' : '' ?>>
                            Middle Blocker
                        </option>

                        <option value="Opposite Hitter"
                        <?= (($data['posisi'] ?? '') == 'Opposite Hitter') ? 'selected' : '' ?>>
                            Opposite Hitter
                        </option>

                        <option value="Libero"
                        <?= (($data['posisi'] ?? '') == 'Libero') ? 'selected' : '' ?>>
                            Libero
                        </option>

                    </select>

                    <?php if (isset($error['posisi'])) { ?>

                        <div class="error">
                            <?= htmlspecialchars($error['posisi'], ENT_QUOTES, 'UTF-8') ?>
                        </div>

                    <?php } ?>

                </div>

                <!-- No. Telefon -->
                <div class="form-group">

                    <label class="form-label">
                        No. Telefon (WhatsApp)
                        <span class="required">*</span>
                    </label>

                    <input type="tel"
                    name="no_tel"
                    class="form-control"
                    placeholder="Contoh: 0123456789"
                    value="<?= htmlspecialchars($data['no_tel'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required>

                    <?php if (isset($error['no_tel'])) { ?>

                        <div class="error">
                            <?= htmlspecialchars($error['no_tel'], ENT_QUOTES, 'UTF-8') ?>
                        </div>

                    <?php } ?>

                </div>

                <!-- Submit Button -->
                <div class="text-center">

                    <button type="submit"
                    name="submit"
                    class="btn-submit">

                        Hantar Permohonan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>