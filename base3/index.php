<?php
// menyambungkan database dengan php
$db = mysqli_connect(
    "localhost", // ip hosting
    "root",
    "",  //username
    "x_pplg_1"   //db name
);

if ($db->connect_erno == 0){
    echo "data anda terhubung"
}else{
    echo "tidak terhubung"
}
?>