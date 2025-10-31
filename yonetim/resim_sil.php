<?php include "baglanti.php";?>

<?php 


if(!empty($_POST["resim"]) && !empty($_POST["yol"])){

    $g_resim_id = $_POST["resim"];
    $g_resim_yol = $_POST["yol"];

    $veriler = $baglanti->prepare("DELETE FROM tbl_galeri_resim WHERE sira=?");
    $veriler->bind_param("s",$g_resim_id);
    $veriler->execute();
    
    unlink('galeri/'.$g_resim_yol);

    echo "Resim Silindi.";

}else{
    echo "Hata Oluştu";
}


    



?>