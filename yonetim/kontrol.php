<?php 

include "baglanti.php";

$_SESSION["uyari"] = "";
$_SESSION["yonetici"] = 0;
$_SESSION["yon_isim"] = "";
$_SESSION["yon_yetki"] = "";



if(!empty($_POST["f_ad"]) && !empty($_POST["f_sifre"])){

    $g_ad = $_POST["f_ad"];
    $g_sifre = $_POST["f_sifre"];

    $veriler = $baglanti->prepare("SELECT * FROM tbl_kullanici WHERE k_ad=? and k_sifre=?");
    $veriler->bind_param("ss",$g_ad, $g_sifre);
    $veriler->execute();
    $veri = $veriler->get_result();
            if($veri->num_rows > 0){
            $bilgi = $veri->fetch_assoc();
            
            
            $_SESSION["yonetici"] = 1;
            $_SESSION["yon_isim"] = $bilgi["k_ad"];
            $_SESSION["yon_yetki"] = $bilgi["yetki"];
            $_SESSION["uyari"] = "Başarıyla Giriş Yapıldı.";
            header("Location: main.php");
            die;

            }else{
                $_SESSION["uyari"] = "Kullanıcı Adı veya Şifre Hatalı!";
                header("Location: index.php");
                die;
            }
   

    
}else{
    $_SESSION["uyari"] = "Lütfen boş alan bırakmayınız!";
    header("Location: index.php");
    die;
}

?>