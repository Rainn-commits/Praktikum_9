<!DOCTYPE html>
<html>
    <head>
        <title> LATIHAN 7 PEMROGRAMAN WEB </title>
    </head> <body>
        <form method="get">
            <table>
                <tr>
                    <td> Nama </td>
                    <td> : </td>
                    <td><input type="text" name="nama"></td> 
                </tr>
                <tr>
                    <td> NIM </td>
                    <td> : </td>
                    <td><input type="text" name="nim"></td> 
                </tr>
                <tr>
                    <td colspan="3" align="center">
                        <input type="submit" name="Submit" value="Simpan">&nbsp; <input type="reset" name="Reset" value="Reset"/>
                    </td>
                </tr>
            </table>
        
        <?php
            if(isset($_GET['Submit'])) { 
                $nama = $_GET['nama']; // Indeks $_GET harus sesuai dengan name di HTML (nama)
                $nim = $_GET['nim'];   // Indeks $_GET harus sesuai dengan name di HTML (nim)

                echo "<br/><br/> INI OUTPUT SESUAI INPUTAN DARI FORM DIATAS <br/>";
                echo "Nama : " . $nama; 
                echo "<br/>NIM : " . $nim; 
            }
        ?>
        </form>
    </body>
</html>