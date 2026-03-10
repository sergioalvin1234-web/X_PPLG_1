<?php include 'kalkulasi.php'; ?>
<html>
    <head>
        <title>Konversi mata uang</title>
    </head>
    <body>
        <h1>Rp <?=$rp; ?></h1>
        <h1>$ <?= $dollar; ?></h1>
        <h1>₿ <?= $baht; ?></h1>
        <h1>¥ <?= $yen;?></h1>
        <hr>
        <form action="number" method="get">
            <label>Rupiah</label>
            <input type="number" name="rupiah">
            <input type="submit" name="dor" value="rp">
            <br>
            <label>dollar</label>
            <input type="number" name="dollar">       
            <input type="submit" name="dor" value="$">
              <br>
            <label>baht</label>
            <input type="number" name="baht">       
            <input type="submit" name="dor" value="$">
              <br>
            <label>yen</label>
            <input type="number" name="yen">       
            <input type="submit" name="dor" value="$">
              <br>
         </form>
         <a href="index.php">
            <button>bersihkan</button>
    </body>
</html>