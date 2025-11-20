<?php
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id       = $koneksi->real_escape_string($_POST['id']); 
    $nama     = $koneksi->real_escape_string($_POST['nama']);
    $email    = $koneksi->real_escape_string($_POST['email']);
    $komentar = $koneksi->real_escape_string($_POST['komentar']);

    $sql = "UPDATE tamu SET 
                nama = '$nama', 
                email = '$email', 
                komentar = '$komentar' 
            WHERE id = '$id'";

  
    $query = $koneksi->query($sql);

    
    if ($query) {
        header("Location: index.php?status=update_sukses");
        exit(); 
    } else {
        echo "Gagal mengupdate data. Error: " . $koneksi->error;
    }
    
    $koneksi->close();

} else {
    echo "Akses tidak diizinkan. Mohon update data melalui formulir edit.";
}
?>