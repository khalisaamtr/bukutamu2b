<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="table-container">
        <h1 style="text-align: center;">List Data Buku Tamu</h1>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Komentar</th>
                    <th>Waktu Input</th> 
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                // Pastikan file database.php sudah ada dan koneksi berhasil
                include('database.php');

                $tampil = mysqli_query($koneksi, 'SELECT * FROM tamu ORDER BY date_created DESC');
                $no = 1;
                while ($data = mysqli_fetch_array($tampil)) {
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $data['nama']; ?></td>
                        <td><?php echo $data['email']; ?></td>
                        <td><?php echo $data['komentar']; ?></td>
                        <td><?php echo $data['date_created']; ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $data['id'] ?>" class="action-btn btn-edit">Edit</a>
                            <a href="hapus.php?id=<?php echo $data['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="action-btn btn-delete">Hapus</a>
                        </td>
                    </tr>
                <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="btn-input-area">
        <p>
            Klik 
            <a href="create.php" class="btn-input">Di sini</a>
            untuk proses input buku tamu
        </p>
    </div>

</body>

</html>