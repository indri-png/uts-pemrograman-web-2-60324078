<?php
$page_title = "Edit Kategori";
require_once 'config/database.php';

// cek ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=ID tidak valid");
    exit();
}

$id_kategori = (int)$_GET['id'];
$errors = [];

// ambil data lama
$stmt = $conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id_kategori);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: index.php?error=Data tidak ditemukan");
    exit();
}

$data = $result->fetch_assoc();

$kode_kategori = $data['kode_kategori'];
$nama_kategori = $data['nama_kategori'];
$deskripsi = $data['deskripsi'];
$status = $data['status'];

$stmt->close();

// proses update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $kode_kategori = escape($conn, trim($_POST['kode_kategori']));
    $nama_kategori = escape($conn, trim($_POST['nama_kategori']));
    $deskripsi = escape($conn, trim($_POST['deskripsi']));
    $status = escape($conn, trim($_POST['status']));

    // validasi kode
    if ($kode_kategori == '') {
        $errors[] = "Kode kategori wajib diisi";
    } elseif (strlen($kode_kategori) < 4 || strlen($kode_kategori) > 10) {
        $errors[] = "Kode kategori harus 4-10 karakter";
    } elseif (strpos($kode_kategori, 'KAT-') !== 0) {
        $errors[] = "Kode harus diawali KAT-";
    }

    // validasi nama
    if ($nama_kategori == '') {
        $errors[] = "Nama kategori wajib diisi";
    } elseif (strlen($nama_kategori) < 3 || strlen($nama_kategori) > 50) {
        $errors[] = "Nama kategori harus 3-50 karakter";
    }

    // validasi deskripsi
    if ($deskripsi != '' && strlen($deskripsi) > 200) {
        $errors[] = "Deskripsi maksimal 200 karakter";
    }

    // validasi status
    if (!in_array($status, ['Aktif', 'Nonaktif'])) {
        $errors[] = "Status tidak valid";
    }

    // cek duplikat kode
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id_kategori FROM kategori WHERE kode_kategori = ? AND id_kategori != ?");
        $stmt->bind_param("si", $kode_kategori, $id_kategori);
        $stmt->execute();
        $cek = $stmt->get_result();

        if ($cek->num_rows > 0) {
            $errors[] = "Kode kategori sudah digunakan";
        }

        $stmt->close();
    }

    // update data
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE kategori SET kode_kategori=?, nama_kategori=?, deskripsi=?, status=? WHERE id_kategori=?");

        $stmt->bind_param("ssssi",
            $kode_kategori,
            $nama_kategori,
            $deskripsi,
            $status,
            $id_kategori
        );

        if ($stmt->execute()) {
            header("Location: index.php?success=Data berhasil diupdate");
            exit();
        } else {
            $errors[] = "Gagal update data";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Edit Kategori</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $error) : ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label>Kode Kategori</label>
                        <input type="text" name="kode_kategori" class="form-control"
                               value="<?= htmlspecialchars($kode_kategori) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control"
                               value="<?= htmlspecialchars($nama_kategori) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"><?= htmlspecialchars($deskripsi) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Status</label><br>
                        <input type="radio" name="status" value="Aktif" <?= $status == 'Aktif' ? 'checked' : '' ?>> Aktif
                        <input type="radio" name="status" value="Nonaktif" <?= $status == 'Nonaktif' ? 'checked' : '' ?>> Nonaktif
                    </div>
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>