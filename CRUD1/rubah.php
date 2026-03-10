<?php 
include'fungsi1.php'; 

// mengambil idnya
$id = cek_data("id_buah");

// cari identitas
$query = "SELECT * FROM keranjang WHERE id_buah = '$id'";

// meyambungkan sql dengan php
$data = mysqli_query(db(), $query);

// megambil nama
$nama = mysqli_fetch_assoc($data);


?>
<html>
<head>
    <title>rubah</title>
</head>
<body>
    <h1>Update data</h1>
    <form action="" method="get">
        <label>Buah terbaru</label>
        <input type="hidden" name="id_buah_upt" value="<? cek_data("id_buah");?>">
        <input type="text" name="buah_upt" placeholder="<?= $nama['nama']; ?>">
        <input type="submit" name="dor" value="rubah">
    </form>
</body>
</html>