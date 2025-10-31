<?php include "baglanti.php"; ?>
<?php 

if(!empty($_POST["f_islem"])){
    $g_islem = $_POST["f_islem"];
}elseif(!empty($_GET["f_islem"])){
    $g_islem = $_GET["f_islem"];
}else{
    header("location: kull_list.php");
}

if($g_islem == 'ekleme'){
    
    if(!empty($_POST["f_isim"]) && !empty($_POST["f_ad"]) && !empty($_POST["f_sifre"]) && !empty($_POST["f_yetki"])){

        $g_isim = $_POST["f_isim"];
        $g_ad = $_POST["f_ad"];
        $g_sifre = $_POST["f_sifre"];
        $g_yetki = $_POST["f_yetki"];

        $veriler = $baglanti->prepare("INSERT INTO tbl_kullanici (isim,k_ad,k_sifre,yetki) VALUES (?,?,?,?)");
        $veriler->bind_param("ssss",$g_isim,$g_ad,$g_sifre,$g_yetki);
        $veriler->execute();
        header("location: kull_list.php");

    }else{
        header("location: kull_list.php");
    }





}elseif($g_islem == 'guncelleme'){
  
    if(!empty($_POST["f_sira"]) && !empty($_POST["f_isim"]) && !empty($_POST["f_ad"]) && !empty($_POST["f_sifre"]) && !empty($_POST["f_yetki"])){

        $g_sira = $_POST["f_sira"];
        $g_isim = $_POST["f_isim"];
        $g_ad = $_POST["f_ad"];
        $g_sifre = $_POST["f_sifre"];
        $g_yetki = $_POST["f_yetki"];

        $veriler = $baglanti->prepare("UPDATE tbl_kullanici SET isim=?, k_ad=?, k_sifre=?, yetki=? WHERE sira=?");
        $veriler->bind_param("sssss",$g_isim,$g_ad,$g_sifre,$g_yetki,$g_sira);
        $veriler->execute();
        header("location: kull_list.php");

    }else{
        header("location: kull_list.php");
    }




    
}elseif($g_islem == 'silme'){
    
    if(!empty($_GET["sira"])){
    $g_sira = $_GET["sira"];

    $veriler = $baglanti->prepare("DELETE FROM tbl_kullanici WHERE sira=?");
    $veriler->bind_param("s",$g_sira);
    $veriler->execute();
    header("location: kull_list.php");

    }else{
    header("location: kull_list.php");
}



    
}else{
    header("location: kull_list.php");
}





?>