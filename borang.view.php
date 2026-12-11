
<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Volleyball</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm mx-auto" style="max-width: 600px;">

        <div class="card-body p-4">

            <!-- Pautan Navigasi Atas -->
            <div class="text-end mb-3">

                <a href="proses.php?jenis=session" class="text-decoration-none">[ Session ]</a>

                <a href="proses.php?jenis=cookies" class="text-decoration-none">[ Cookies ]</a>

                <a href="proses.php?jenis=mysql" class="text-decoration-none">[ MySQL ]</a>

            </div>

            <h3 class="text-center mb-4">
                Borang Permohonan Kelab / Pasukan Volleyball
            </h3>

            <form action="proses.php" method="POST">

                <!-- Nama Pemain -->
                <div class="mb-3">

                    <label for="nama" class="form-label fw-bold">
                        Nama Penuh Pemain <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control" id="nama" name="nama"
                        value="<?= htmlspecialchars($lama['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

                    <?php if (isset($error['nama'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($error['nama'], ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    <?php endif; ?>

                </div>

                <!-- No. Matrik -->
                <div class="mb-3">

                    <label for="no_matrik" class="form-label fw-bold">
                        No. Matrik <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control" id="no_matrik" name="no_matrik"
                        placeholder="Contoh: 18DDT22F1001"
                        value="<?= htmlspecialchars($lama['no_matrik'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

                    <?php if (isset($error['no_matrik'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($error['no_matrik'], ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    <?php endif; ?>

                </div>

                <!-- Posisi Pilihan -->
                <div class="mb-3">

                    <label for="posisi" class="form-label fw-bold">
                        Posisi Pilihan <span class="text-danger">*</span>
                    </label>

                    <select class="form-select" id="posisi" name="posisi" required>

                        <option value="">-- Sila Pilih Posisi --</option>

                        <option value="Setter" <?= (($lama['posisi'] ?? '') == 'Setter') ? 'selected' : '' ?>>
                            Setter
                        </option>

                        <option value="Outside Hitter (Spiker)" <?= (($lama['posisi'] ?? '') == 'Outside Hitter (Spiker)') ? 'selected' : '' ?>>
                            Outside Hitter (Spiker)
                        </option>

                        <option value="Middle Blocker" <?= (($lama['posisi'] ?? '') == 'Middle Blocker') ? 'selected' : '' ?>>
                            Middle Blocker
                        </option>

                        <option value="Opposite Hitter" <?= (($lama['posisi'] ?? '') == 'Opposite Hitter') ? 'selected' : '' ?>>
                            Opposite Hitter
                        </option>

                        <option value="Libero" <?= (($lama['posisi'] ?? '') == 'Libero') ? 'selected' : '' ?>>
                            Libero
                        </option>

                    </select>

                    <?php if (isset($error['posisi'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($error['posisi'], ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    <?php endif; ?>

                </div>

                <!-- No. Telefon -->
                <div class="mb-3">

                    <label for="no_tel" class="form-label fw-bold">
                        No. Telefon (WhatsApp) <span class="text-danger">*</span>
                    </label>

                    <input type="text" class="form-control" id="no_tel" name="no_tel"
                        placeholder="Contoh: 0123456789"
                        value="<?= htmlspecialchars($lama['no_tel'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>

                    <?php if (isset($error['no_tel'])): ?>
                        <small class="text-danger">
                            <?= htmlspecialchars($error['no_tel'], ENT_QUOTES, 'UTF-8') ?>
                        </small>
                    <?php endif; ?>

                </div>

                <!-- Butang Hantar -->
                <div class="d-grid mt-4">

                    <button type="submit" class="btn btn-primary">
                        Hantar Permohonan Volleyball
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>
