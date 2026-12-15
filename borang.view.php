<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Volleyball</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light py-4">

<div class="container" style="max-width: 700px;">

    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="index.php?show=session" class="btn btn-primary btn-sm">Session</a>

        <a href="index.php?show=cookies" class="btn btn-success btn-sm">Cookies</a>

        <a href="index.php?show=mysql" class="btn btn-warning btn-sm">MySQL</a>

    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white text-center py-3">

            <h3 class="h4 mb-0">Borang Permohonan Kelab / Pasukan Volleyball</h3>

        </div>

        <div class="card-body p-4">

            <?php if (isset($error['db'])) { ?>

                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error['db'], ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php } ?>

            <form action="proses.php" method="POST">

                <h4 class="h5 mb-4">Butiran Permohonan Pemain</h4>

                <div class="mb-3">

                    <label for="nama" class="form-label fw-bold">
                        Nama Penuh Pemain
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                    id="nama"
                    name="nama"
                    class="form-control <?= isset($error['nama']) ? 'is-invalid' : '' ?>"
                    value="<?= htmlspecialchars($data['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required>

                    <?php if (isset($error['nama'])) { ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($error['nama'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php } ?>

                </div>

                <div class="mb-3">

                    <label for="no_matrik" class="form-label fw-bold">
                        No. Matrik
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                    id="no_matrik"
                    name="no_matrik"
                    class="form-control <?= isset($error['no_matrik']) ? 'is-invalid' : '' ?>"
                    placeholder="Contoh: 18DDT22F1001"
                    value="<?= htmlspecialchars($data['no_matrik'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required>

                    <?php if (isset($error['no_matrik'])) { ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($error['no_matrik'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php } ?>

                </div>

                <div class="mb-3">

                    <label for="posisi" class="form-label fw-bold">
                        Posisi Pilihan
                        <span class="text-danger">*</span>
                    </label>

                    <select id="posisi"
                    name="posisi"
                    class="form-select <?= isset($error['posisi']) ? 'is-invalid' : '' ?>"
                    required>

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
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($error['posisi'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php } ?>

                </div>

                <div class="mb-4">

                    <label for="no_tel" class="form-label fw-bold">
                        No. Telefon (WhatsApp)
                        <span class="text-danger">*</span>
                    </label>

                    <input type="tel"
                    id="no_tel"
                    name="no_tel"
                    class="form-control <?= isset($error['no_tel']) ? 'is-invalid' : '' ?>"
                    placeholder="Contoh: 0123456789"
                    value="<?= htmlspecialchars($data['no_tel'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required>

                    <?php if (isset($error['no_tel'])) { ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($error['no_tel'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php } ?>

                </div>

                <div class="text-center">

                    <button type="submit" name="submit" class="btn btn-primary px-4">
                        Hantar Permohonan
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>