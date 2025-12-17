<!DOCTYPE html>
<html>
    <head>
        <title> LATIHAN 8 PEMROGRAMAN WEB </title> 
    </head> 
    <body>
        <?php
            #cara pertama mendeklrasikan array 1 dimensi
            print ("CARA PERTAMA MENDEKLARASIKAN ARRAY 1 DIMENSI: <br/>");
            $kota [0] = "Yogyakarta";
            $kota [1] = "Jakarta";
            $kota [2] = "Malang";
            print ("Kota Pilihanmu: {$kota[2]}"); 

            echo "<br/><br/><br/>";

            #cara kedua mendeklarasikan array 2 dimensi
            print ("CARA KEDUA MENDEKLARASIKAN ARRAY 1 DIMENSI: <br/>");
            $kota2 = array(0=>"Jember", 1=>"Bondowoso", 2=>"Surabaya");
            print ("Kota Pilihanmu: {$kota2[2]}"); 

            echo "<br/><br/><br/>";
            
            #cara ketiga mendeklarasikan array dengan nilai index berupa teks, bukan angka.
            print ("CARA KETIGA MENDEKLARASIKAN ARRAY 1 DIMENSI (ASSOCIATIVE): <br/>");
            $inisialkota = array ("JBR"=>"Jember", "SDA"=>"Sidoarjo", "SBY"=>"Surabaya"); 
            echo "Inisial JBR adalah Kota: " . $inisialkota["JBR"];
        ?>
    </body>
</html>