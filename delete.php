<?php
require_once 'config/database.php';
 
// TODO: Validasi ID dari GET
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header("Location: index.php?error=ID kategori tidak valid");
        exit();
    }

$id_kategori = (int)$_GET['id'];
 
// TODO: Cek keberadaan data
    $stmt = $conn->prepare("SELECT nama_kategori FROM kategori WHERE id_kategori = ?");
    $stmt->bind_param("i", $id_kategori);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        header("Location: index.php?error=Data tidak ditemukan");
        exit();
    }

    $data = $result->fetch_assoc();
    $nama_kategori = $data['nama_kategori'];
    $stmt->close();
 
// TODO: Delete data
    $stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori = ?");
    $stmt->bind_param("i", $id_kategori);

    if ($stmt->execute()) {

        if ($stmt->affected_rows > 0) {
            $stmt->close();

            // TODO: Redirect dengan pesan sukses
            header("Location: index.php?success=" . urlencode("Kategori '$nama_kategori' berhasil dihapus"));
            exit();
        } else {
            $stmt->close();

// TODO: Redirect dengan pesan
    header("Location: index.php?error=Gagal menghapus data");
            exit();
        }

    } else {
        $error = $stmt->error;
        $stmt->close();

        header("Location: index.php?error=" . urlencode("Error database: $error"));
        exit();
    }
    ?>
