<?php
require 'koneksi.php';

if (isset($_GET['id'])) {
    
    $id = $koneksi->real_escape_string($_GET['id']);

    $sql = "DELETE FROM tamu WHERE id = '$id'";
    $query = $koneksi->query($sql);

    if ($query) {
        header("Location: index.php?status=hapus_sukses");
        exit(); 
    } else {
        echo "Gagal menghapus data. Error: " . $koneksi->error;
    }

} else {
    echo "ID tidak ditemukan.";
}

$koneksi->close();
?>