<?php include 'proses.php'; ?>

<html>
    <head>
        <title>OOP Sederhana</title>
    </head>
    <body>
        <h1><?= $cek->cek_data("nama"); ?></h1>
        <hr>
        <form action="" method="get">
            <label for="">Nama</label>
            <input type="text" name="nama">
            <input type="submit" value="KIRIM">
        </form>
    </body>
</html>