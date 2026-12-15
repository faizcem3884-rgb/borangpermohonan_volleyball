<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Volleyball Registration Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">🏐 Volleyball Team Registration Form</h3>

            <div>
                <a href="index.php?sumber=session" class="btn btn-light btn-sm">Session</a>
                <a href="index.php?sumber=cookies" class="btn btn-success btn-sm">Cookies</a>
                <a href="index.php?sumber=mysql" class="btn btn-dark btn-sm">MySQL</a>
            </div>
        </div>

        <div class="card-body">

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">Registration submitted successfully!</div>
            <?php endif; ?>

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>

                    <input type="text" name="nama" class="form-control"
                    value="<?= htmlspecialchars($data['nama'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['nama'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Playing Position <span class="text-danger">*</span></label>

                    <select name="posisi" class="form-select">

                        <option value="">-- Select Position --</option>

                        <?php foreach ($senarai_posisi as $item): ?>

                            <option value="<?= htmlspecialchars($item) ?>"
                            <?= ($data['posisi'] ?? '') == $item ? 'selected' : '' ?>>

                                <?= htmlspecialchars($item) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['posisi'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Matric Number <span class="text-danger">*</span></label>

                    <input type="text" name="no_matrik" class="form-control"
                    value="<?= htmlspecialchars($data['no_matrik'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['no_matrik'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>

                    <input type="tel" name="no_telefon" class="form-control" placeholder="e.g. 012-3456789"
                    value="<?= htmlspecialchars($data['no_telefon'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['no_telefon'] ?? '') ?>
                    </small>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Submit Registration
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
