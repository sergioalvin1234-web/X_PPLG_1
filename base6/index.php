<?php include 'db.php'; ?>
<!-- buat sama seperti diatas tapiii -->
 <!-- yang di ambil cuma nama -->
<html>
    <head>
        <title>Ambil data dari db</title>
        <link rel="stylessheet" href="style.css">
    </head>
    <body>
        
        <h1>Daftar Guru Kesayangan</h1>
        <a href="tambah.php">tambah guru</a>
        <table border=1>
     

        <?php
        // query = permintaan, kita minta data ke db
        $data = mysqli_query(
            $db,
            "SELECT * FROM jadwal"
        );

        // cara mengambil data sesuai kolom
        foreach($data as $item){
            ?>
            <tr> 
                <td><?= $item['no'] ?></td>
                <td><?= $item['nama_guru'] ?></td>
                <td><?= $item['nama_pelajaran'] ?></td>
                <td><?= $item['hari'] ?></td>
            </tr>
        
            <?php
        }

        ?>
        </table>
        <h1>Daftar  Temen Kesayangan</h1>
        <a href="tambah_temen.php">tambah teman </a>
    </body>
</html>


