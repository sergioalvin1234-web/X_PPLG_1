<?php
$a = "sergio";
echo $a;

class mobile{
    //variable = attribut 
   public $merek = "fortuner";
    //  fungction = methods
    function jalan($move){
        return $move;
    }     
    }
// instalasi =instance
$a = new mobil;

// object
echo $a->merek;
echo "<br>";
echo $a->jalan("jalan ke kanan");
?>