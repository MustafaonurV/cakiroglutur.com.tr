<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
    ob_start();    
    $vt_host = "localhost";
    $vt_kull = "root";
    $vt_sifre = "";
    $vt_ad = "ogr_bilgi";
    
    $baglanti = new mysqli($vt_host,$vt_kull,$vt_sifre,$vt_ad);
   // $veriler = $baglanti->prepare("SELECT * FROM tbl_ogrenci"); 
   //$veriler->execute();

   //$veri = $veriler->get_result();
   // if($veri->num_rows > 0){
   //     while ($bilgi = $veri->fetch_assoc()) {
          //  echo $bilgi["ad"]." - ";
           // echo $bilgi["soyad"]." - ";
           // echo $bilgi["ogr_no"]." - ";
           // echo $bilgi["bolum"]."<br>";
       // }
   // }


    


?>