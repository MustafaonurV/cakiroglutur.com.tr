<?php include "baglanti.php"; ?>
<?php 

if(!empty($_POST["f_islem"])){
    $g_islem = $_POST["f_islem"];
}elseif(!empty($_GET["f_islem"])){
    $g_islem = $_GET["f_islem"];
}else{
    header("location: slider_list.php");
}

if($g_islem == 'ekleme'){
    
    if(!empty($_POST["f_ust_yazi"]) && !empty($_POST["f_alt_yazi"]) && !empty($_FILES["f_fotograf"])){

        $g_ust_yazi = $_POST["f_ust_yazi"];
        $g_alt_yazi = $_POST["f_alt_yazi"];
        $g_fotograf = $_FILES["f_fotograf"];

        $yeni_isim = uniqid() . '.' . pathinfo($g_fotograf["name"], PATHINFO_EXTENSION);
        $hedef_klasor = "galeri/";
        if(move_uploaded_file($g_fotograf["tmp_name"], $hedef_klasor . $yeni_isim)){
            $veriler = $baglanti->prepare("INSERT INTO tbl_slider (ust_yazi, alt_yazi, fotograf) VALUES (?,?,?)");
            $veriler->bind_param("sss", $g_ust_yazi, $g_alt_yazi, $yeni_isim);
            $veriler->execute();
        }
        header("location: slider_list.php");

    }else{
        header("location: slider_list.php");
    }

}elseif($g_islem == 'guncelleme'){
  
    if(!empty($_POST["f_sira"]) && !empty($_POST["f_ust_yazi"]) && !empty($_POST["f_alt_yazi"])){

        $g_sira = $_POST["f_sira"];
        $g_ust_yazi = $_POST["f_ust_yazi"];
        $g_alt_yazi = $_POST["f_alt_yazi"];

        if(!empty($_FILES["f_fotograf"]["name"])){
            $g_fotograf = $_FILES["f_fotograf"];
            $yeni_isim = uniqid() . '.' . pathinfo($g_fotograf["name"], PATHINFO_EXTENSION);
            $hedef_klasor = "galeri/";
            
            
            $veriler = $baglanti->prepare("SELECT fotograf FROM tbl_slider WHERE sira=?");
            $veriler->bind_param("s", $g_sira);
            $veriler->execute();
            $veri = $veriler->get_result();
            if($veri->num_rows > 0){
                $bilgi = $veri->fetch_assoc();
                if(file_exists($hedef_klasor . $bilgi["fotograf"])){
                    unlink($hedef_klasor . $bilgi["fotograf"]);
                }
            }

            if(move_uploaded_file($g_fotograf["tmp_name"], $hedef_klasor . $yeni_isim)){
                $veriler = $baglanti->prepare("UPDATE tbl_slider SET ust_yazi=?, alt_yazi=?, fotograf=? WHERE sira=?");
                $veriler->bind_param("ssss", $g_ust_yazi, $g_alt_yazi, $yeni_isim, $g_sira);
            }
        } else {
            $veriler = $baglanti->prepare("UPDATE tbl_slider SET ust_yazi=?, alt_yazi=? WHERE sira=?");
            $veriler->bind_param("sss", $g_ust_yazi, $g_alt_yazi, $g_sira);
        }

        $veriler->execute();
        header("location: slider_list.php");

    }else{
        header("location: slider_list.php");
    }

}elseif($g_islem == 'silme'){
    
    if(!empty($_GET["sira"])){
        $g_sira = $_GET["sira"];

        $veriler = $baglanti->prepare("SELECT fotograf FROM tbl_slider WHERE sira=?");
        $veriler->bind_param("s", $g_sira);
        $veriler->execute();
        $veri = $veriler->get_result();
        if($veri->num_rows > 0){
            $bilgi = $veri->fetch_assoc();
            $file_path = "galeri/" . $bilgi["fotograf"];
            if(file_exists($file_path)){
                unlink($file_path);
            }
        }

        $veriler = $baglanti->prepare("DELETE FROM tbl_slider WHERE sira=?");
        $veriler->bind_param("s", $g_sira);
        $veriler->execute();
        header("location: slider_list.php");

    }else{
        header("location: slider_list.php");
    }

}elseif($g_islem == 'foto_sil') {
    $sira = $_GET["sira"];
    $redirect = $_GET["redirect"] ?? "slider_list.php";

    
    $veriler = $baglanti->prepare("SELECT fotograf FROM tbl_slider WHERE sira=?");
    $veriler->bind_param("s", $sira);
    $veriler->execute();
    $veri = $veriler->get_result();
    if ($veri->num_rows > 0) {
        $bilgi = $veri->fetch_assoc();
        $foto_path = "galeri/" . $bilgi["fotograf"];
        if (file_exists($foto_path)) {
            unlink($foto_path);
        }
        $sil = $baglanti->prepare("UPDATE tbl_slider SET fotograf='' WHERE sira=?");
        $sil->bind_param("s", $sira);
        $sil->execute();
    }

    header("Location: $redirect");
    exit;
}else{
    header("location: slider_list.php");
}
?>
