<?php
fungction angka(){
    echo 17;
}
fungction angka1(){
    return 17;
}
$umur = 17;
if (umur >= 17){
    echo "ktp";
}else{
    echo"todak punya ktp
}

function cek_data($target){
    if(isset($_GET[$target])== true){
        echo $_GET[$target];
    }else{
        echo "data belum ada";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcion isset</title>
</head>
<body>
    <h1>isset</h1>
    <h3>isset = apakah sudah di set</h3>
    <hr>
    <h1><?php cek_data('nama');  ?></h1>
    <h1><?php cek_data('umur');?></h1>
    <hr>
    <h1>
        <?php
        isset($_GET['nama']);
        ?>
    </h1>
   <form action="" method="get">
    <label>nama</lebel>
    <input type="text" name="nama">
    <label>umur</label>
    <input type="number" name="umur">
    <input type="submit" value="kirim">
</form>
</body>
</html>