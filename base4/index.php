<?php
include 'connect.php';
$data = mysqli_query(
    $db,
   "select * from JADWAL"
);

// tipe data list
$jadwal = ["sejarah "
        "cloud computing",
        "distrik 1",
       " digital marketing";
       "kriminalogi"
    
];

$buah = [
   [ "kiwi","melon","anggur ijo"]
   ["pear"], [aple], klengkeng
];

echo $buah [0][2];
echo "<br>";

for ($a = 0; $a <= 2; $a++){
    echo $a;
    echo "<br>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ambil data dari data base</title>
</head>
<body>
    
</body>
</html>