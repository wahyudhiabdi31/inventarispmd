<?php
session_start();
include('../config/conn.php');
include('../config/function.php');

// Tambah atau Ubah Barang
if (isset($_POST['tambah']) || isset($_POST['ubah'])) {
    $idbarang = isset($_POST['idbarang']) ? $_POST['idbarang'] : null; // Menggunakan isset() untuk menghindari error
    $nama_barang = $_POST['nama_barang'];
    $kategori_id = $_POST['kategori_id'];
    $keterangan = $_POST['keterangan'];
    $stok = $_POST['stok']; // Ambil stok dari input

    if ($idbarang) {
        // Jika ID barang ada, maka lakukan update data
        $update = mysqli_query($con, "UPDATE barang 
                                      SET kategori_id='$kategori_id', 
                                          nama_barang='$nama_barang', 
                                          keterangan='$keterangan', 
                                          stok='$stok' 
                                      WHERE idbarang='$idbarang'");

        if ($update) {
            $_SESSION['success'] = 'Berhasil mengubah data barang';
        } else {
            $_SESSION['error'] = 'Gagal mengubah data barang';
        }
    } else {
        // Jika ID barang kosong, tambahkan data baru
        $insert = mysqli_query($con, "INSERT INTO barang (kategori_id, nama_barang, keterangan, stok) 
                                      VALUES ('$kategori_id', '$nama_barang', '$keterangan', '$stok')");

        if ($insert) {
            $_SESSION['success'] = 'Berhasil menambahkan data barang';
        } else {
            $_SESSION['error'] = 'Gagal menambahkan data barang';
        }
    }

    header('Location: ../?barang');
    exit();
}

// Hapus Barang
if (decrypt($_GET['act']) == 'delete' && isset($_GET['id']) && $_GET['id'] != "") {
    $id = decrypt($_GET['id']);
    $delete = mysqli_query($con, "DELETE FROM barang WHERE idbarang='$id'");

    if ($delete) {
        $_SESSION['success'] = "Data barang berhasil dihapus";
    } else {
        $_SESSION['error'] = "Data barang gagal dihapus";
    }

    header('Location: ../?barang');
    exit();
}

// Barang Masuk - Menambah Stok Barang
if (isset($_POST['barang_masuk'])) {
    $idbarang = $_POST['idbarang'];
    $jumlah_masuk = $_POST['jumlah'];

    // Update stok barang (menambahkan jumlah)
    $update_stok_masuk = mysqli_query($con, "UPDATE barang SET stok = stok + '$jumlah_masuk' WHERE idbarang = '$idbarang'");

    if ($update_stok_masuk) {
        $_SESSION['success'] = 'Stok barang berhasil ditambahkan';
    } else {
        $_SESSION['error'] = 'Gagal menambahkan stok barang';
    }

    header('Location: ../?barang_masuk');
    exit();
}

// Barang Keluar - Mengurangi Stok Barang
if (isset($_POST['barang_keluar'])) {
    $idbarang = $_POST['idbarang'];
    $jumlah_keluar = $_POST['jumlah'];

    // Periksa apakah stok mencukupi
    $cek_stok = mysqli_query($con, "SELECT stok FROM barang WHERE idbarang = '$idbarang'");
    $data_stok = mysqli_fetch_assoc($cek_stok);

    if ($data_stok['stok'] >= $jumlah_keluar) {
        // Update stok barang (mengurangi jumlah)
        $update_stok_keluar = mysqli_query($con, "UPDATE barang SET stok = stok - '$jumlah_keluar' WHERE idbarang = '$idbarang'");

        if ($update_stok_keluar) {
            $_SESSION['success'] = 'Stok barang berhasil dikurangi';
        } else {
            $_SESSION['error'] = 'Gagal mengurangi stok barang';
        }
    } else {
        $_SESSION['error'] = 'Stok tidak mencukupi untuk barang keluar';
    }

    header('Location: ../?barang_keluar');
    exit();
}
?>
