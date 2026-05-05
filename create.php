<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori - UTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/database.php';
    
    $errors = [];
    $kode_kategori = '';
    $nama_kategori = '';
    $deskripsi = '';
    $status = 'Aktif';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // TODO: Ambil dan sanitasi data dari form
        $kode_kategori = escape($conn, trim($_POST['kode_kategori']));
        $nama_kategori = escape($conn, trim($_POST['nama_kategori']));
        $deskripsi = escape($conn, trim($_POST['deskripsi']));
        $status = escape($conn, trim($_POST['status']));
        
        // TODO: Validasi kode kategori
        if ($kode_kategori == '') {
            $errors[] = "Kode kategori wajib diisi";
        } elseif (strlen($kode_kategori) < 4 || strlen($kode_kategori) > 10) {
            $errors[] = "Kode kategori harus 4-10 karakter";
        } elseif (strpos($kode_kategori, 'KAT-') !== 0) {
            $errors[] = "Kode harus diawali KAT-";
        }
        
        // TODO: Validasi nama kategori
        if ($nama_kategori == '') {
            $errors[] = "Nama kategori wajib diisi";
        } elseif (strlen($nama_kategori) < 3 || strlen($nama_kategori) > 50) {
            $errors[] = "Nama kategori harus 3-50 karakter";
        }
        
        // TODO: Validasi deskripsi
        if ($deskripsi != '' && strlen($deskripsi) > 200) {
            $errors[] = "Deskripsi maksimal 200 karakter";
        }

        // TODO: Validasi Status
        if (!in_array($status, ['Aktif', 'Nonaktif'])) {
            $errors[] = "Status tidak valid";
        }

        // TODO: Cek duplikasi kode
        if (empty($errors)) {
            $stmt = $conn->prepare("SELECT id_kategori FROM kategori WHERE kode_kategori = ?");
            $stmt->bind_param("s", $kode_kategori);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $errors[] = "Kode kategori sudah ada";
            }

            $stmt->close();
        }
        
        // TODO: Jika tidak ada error, insert data
         if (count($errors) == 0) {
            $stmt = $conn->prepare("INSERT INTO kategori (kode_kategori, nama_kategori, deskripsi, status) VALUES (?, ?, ?, ?)");
            
            $stmt->bind_param("ssss", 
                $kode_kategori,
                $nama_kategori,
                $deskripsi,
                $status
            );
            
            if ($stmt->execute()) {
                header("Location: index.php?success=" . urlencode("Kategori '$nama_kategori' berhasil ditambahkan"));
                exit();
            } else {
                $errors[] = "Error database: " . $stmt->error;
            }
            
            $stmt->close();
        }
    }
    ?>
    
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Tambah Kategori Baru</h4>
                    </div>
                    <div class="card-body">
                        <!-- TODO: Tampilkan error jika ada -->
                         <?php if (count($errors) > 0): ?>
                        <div class="alert alert-danger">
                            <h6><i class="bi bi-exclamation-triangle"></i> Terdapat kesalahan:</h6>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <!-- TODO: Form fields -->
                             <div class="mb-3">
                                <label>Kode Kategori</label>
                                <input type="text" name="kode_kategori" class="form-control" value="<?= $kode_kategori ?>">
                            </div>

                            <div class="mb-3">
                                <label>Nama Kategori</label>
                                <input type="text" name="nama_kategori" class="form-control" value="<?= $nama_kategori ?>">
                            </div>

                            <div class="mb-3">
                                <label>Deskripsi</label>
                                <textarea name="deskripsi" class="form-control"><?= $deskripsi ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label>Status</label><br>
                                <input type="radio" name="status" value="Aktif" <?= $status == 'Aktif' ? 'checked' : '' ?>> Aktif
                                <input type="radio" name="status" value="Nonaktif" <?= $status == 'Nonaktif' ? 'checked' : '' ?>> Nonaktif
                            </div>
                                                        
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="index.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>