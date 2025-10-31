<?php include "baglanti.php"; ?>

<?php 

if(!empty($_POST["f_islem"])){
    $g_islem = $_POST["f_islem"];
}elseif(!empty($_GET["f_islem"])){
    $g_islem = $_GET["f_islem"];
}else{
    header("location: galeri_list.php");
}

if($g_islem == 'ekleme'){
    if(!empty($_FILES["gorsel"]["name"])){
        $gorsel = $_FILES["gorsel"];
        $yeni_isim = uniqid() . '.' . pathinfo($gorsel["name"], PATHINFO_EXTENSION);
        $hedef_klasor = "galeri/";
        if(move_uploaded_file($gorsel["tmp_name"], $hedef_klasor . $yeni_isim)){
            $veriler = $baglanti->prepare("INSERT INTO tbl_foto_galeri (gorsel) VALUES (?)");
            $veriler->bind_param("s", $yeni_isim);
            $veriler->execute();
        }
    }
    header("location: galeri_list.php");

}elseif($g_islem == 'silme'){
    if(!empty($_GET["sira"])){
        $sira = $_GET["sira"];

        $sorgu = $baglanti->prepare("SELECT gorsel FROM tbl_foto_galeri WHERE sira=?");
        $sorgu->bind_param("i", $sira);
        $sorgu->execute();
        $sorgu->bind_result($gorsel);
        $sorgu->fetch();
        $sorgu->close();

        if(!empty($gorsel)){
            $file_path = "galeri/" . $gorsel;

            if(file_exists($file_path)){
                unlink($file_path);
            }

            $veriler = $baglanti->prepare("DELETE FROM tbl_foto_galeri WHERE sira=?");
            $veriler->bind_param("i", $sira);
            $veriler->execute();
        }
    }

    if (isset($_GET['gorsel'])) {
        $gorsel = $_GET['gorsel'];
        $dosyaYolu = __DIR__ . "/galeri/" . $gorsel;

        if (file_exists($dosyaYolu)) {
            unlink($dosyaYolu);
        }

        $sorgu = $baglanti->prepare("DELETE FROM tbl_foto_galeri WHERE gorsel = ?");
        $sorgu->bind_param("s", $gorsel);
        $sorgu->execute();
    }

    header("location: galeri_list.php");

}else{
    header("location: galeri_list.php");
}
?>
