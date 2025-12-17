<!DOCTYPE html>
<html>
    <head>
        <title> LATIHAN 9 PEMROGRAMAN WEB </title> 
    </head> 
    <body>
        <?php
            # Cara pertama mendeklarasikan array multidimensi 
            print ("CARA PERTAMA MENDEKLARASIKAN ARRAY MULTIDIMENSI: <br/>");
            $buah = array (
                "apel"=> array("warna"=>"merah", "rasa"=>"manis"),
                "pisang"=> array ("warna"=>"kuning", "rasa"=>"manis")
            );
            
            print "Warna buah apel adalah " . $buah ["apel"]["warna"] . "<br/>"; // Perbaikan sintaks: menggunakan titik (.)
            print "Warna buah pisang adalah " . $buah ["pisang"]["warna"] . "<br/>"; // Perbaikan sintaks: menambahkan <br/>

            echo "<br/><br/><br/>";

            # Cara kedua mendeklarasikan array multidimensi
            print ("CARA KEDUA MENDEKLARASIKAN ARRAY MULTIDIMENSI: <br/>");
            $buah = array (
                array ("apel", "merah", "manis"),
                array ("pisang", "kuning", "manis")
            );
            
            echo $buah[0][0] . ", warna: " . $buah[0][1] . ", rasa: " . $buah[0][2] . "<br/>";
            echo $buah[1][0] . ", warna: " . $buah[1][1] . ", rasa: " . $buah[1][2] . "<br/>";
        ?>
    </body>
</html>