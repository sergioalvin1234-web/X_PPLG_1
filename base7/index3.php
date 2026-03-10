<?php

function cek_data($data){
    if(isset($_GET[$data]) == true){;
    return $_GET[$data];
}else{
    return"data da do";
}
}

?>
<html>
    <head>
        <title>USK Pass test</title>
        <style>
            .bapak{
                display:flex;
                flex-direction: column;
                gap: 5px;              
            }
            .nama, .nilai, .lulus{
                display: flex;
                gap: 5px;
                padding: 5px;
            }
        </style>
    </head>
    <body>
    <!-- siapkan 2 input -->
     <!-- 1.input nama -->
      <!-- 2input nilai. -->
       <!-- ktp = 80 atau   lebih -->
        <h1><?php echo cek_data('nama');?></h1>

        <h1>
            <?php 
          
            if (cek_data('nilai') ==  "data da do"){
                echo "data da do";
                       }
      else if (cek_data('nilai') >= 80){
        if (cek_data('nilai') > 100){
            echo"aneh!! nilai anda tidak terdaftar ";
            
        }else{
            echo "lulus! pintar nilai anda adalah ";
            echo cek_data('nilai');
        }
        }else{
            echo"tidak lulus! dasar bego  nilai anda adalah ";
            echo cek_data('nilai');
        }
        ?>
        </h1>

        <hr>
        <form action="" method="get">
            
        <div class="bapak">
            <div class="nama">
            <label>nama lengakap</label>
            <input type="text" name="nama">
             </div>

           
           <div class="nilai">
              <label>nilai</label>
            <input type="number" name="nilai">
          <div class="lulus">
            <input type="submit" value="cek lulus">
            </div>
             </div>

        </div>

        </form>
    </body>
</html>         