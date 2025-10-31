<?php 
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>

        <div class="col-md-9 orta_alan">
            <?php 
            if (!empty($_POST["f_islem"])) {
                $islem = $_POST["f_islem"];
            } elseif (!empty($_GET["f_islem"])) {
                $islem = $_GET["f_islem"];
            } else {
                header("location: hakkimizda_list.php");
                exit;
            }

            if ($islem == 'ekleme') {
                if (!empty($_POST["f_baslik"]) && !empty($_POST["f_baslik_metin"])) {
                    $baslik = $_POST["f_baslik"];
                    $baslik_metin = $_POST["f_baslik_metin"];
                    $baslik_iki = $_POST["f_baslik_iki"] ?? null;
                    $baslik_iki_metin = $_POST["f_baslik_iki_metin"] ?? null;
                    $baslik_uc = $_POST["f_baslik_uc"] ?? null;
                    $baslik_uc_metin = $_POST["f_baslik_uc_metin"] ?? null;
                    $resim_dosya = $_FILES["f_resim"] ?? null;

                    $yeni_isim = null;
                    if ($resim_dosya && !empty($resim_dosya["name"])) {
                        $yeni_isim = uniqid() . '.' . pathinfo($resim_dosya["name"], PATHINFO_EXTENSION);
                        $hedef_klasor = "galeri/";

                        if (!is_dir($hedef_klasor)) {
                            mkdir($hedef_klasor, 0777, true);
                        }

                        move_uploaded_file($resim_dosya["tmp_name"], $hedef_klasor . $yeni_isim);
                    } else {
                        $yeni_isim = "";
                    }

                    $sorgu = $baglanti->prepare("INSERT INTO tbl_hakkimizda (baslik, baslik_metin, baslik_iki, baslik_iki_metin, baslik_uc, baslik_uc_metin, resim) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $sorgu->bind_param("sssssss", $baslik, $baslik_metin, $baslik_iki, $baslik_iki_metin, $baslik_uc, $baslik_uc_metin, $yeni_isim);
                    $sorgu->execute();
                }
                header("location: hakkimizda_list.php");
                exit;
            } elseif ($islem == 'guncelleme') {
                if (!empty($_POST["f_id"]) && !empty($_POST["f_baslik"]) && !empty($_POST["f_baslik_metin"])) {
                    $id = $_POST["f_id"];
                    $baslik = $_POST["f_baslik"];
                    $baslik_metin = $_POST["f_baslik_metin"];
                    $baslik_iki = $_POST["f_baslik_iki"];
                    $baslik_iki_metin = $_POST["f_baslik_iki_metin"];
                    $baslik_uc = $_POST["f_baslik_uc"];
                    $baslik_uc_metin = $_POST["f_baslik_uc_metin"];
                    $mevcut_resim = $_POST["f_existing_fotograf"];
                    $resim = $mevcut_resim;

                    if (!empty($_FILES["f_fotograf"]["name"])) {
                        $g_fotograf = $_FILES["f_fotograf"];
                        $yeni_isim = uniqid() . '.' . pathinfo($g_fotograf["name"], PATHINFO_EXTENSION);
                        $hedef_klasor = "galeri/";

                        
                        if (!empty($mevcut_resim) && file_exists($hedef_klasor . $mevcut_resim)) {
                            unlink($hedef_klasor . $mevcut_resim);
                        }

                        if (move_uploaded_file($g_fotograf["tmp_name"], $hedef_klasor . $yeni_isim)) {
                            $resim = $yeni_isim;
                        }
                    }

                    $sorgu = $baglanti->prepare("UPDATE tbl_hakkimizda SET baslik=?, baslik_metin=?, baslik_iki=?, baslik_iki_metin=?, baslik_uc=?, baslik_uc_metin=?, resim=? WHERE sira=?");
                    $sorgu->bind_param("sssssssi", $baslik, $baslik_metin, $baslik_iki, $baslik_iki_metin, $baslik_uc, $baslik_uc_metin, $resim, $id);

                    if ($sorgu->execute()) {
                        header("Location: hakkimizda_list.php?id=$id&success=1");
                    } else {
                        echo "Hata: " . $sorgu->error;
                    }
                    $sorgu->close();
                }
                exit;
            } elseif ($islem == 'silme') {
                if (!empty($_GET["id"])) {
                    $id = $_GET["id"];

                    $sorgu = $baglanti->prepare("SELECT resim FROM tbl_hakkimizda WHERE sira=?");
                    $sorgu->bind_param("i", $id);
                    $sorgu->execute();
                    $sonuc = $sorgu->get_result();
                    if ($sonuc->num_rows > 0) {
                        $bilgi = $sonuc->fetch_assoc();
                        $dosya_yolu = "galeri/" . $bilgi["resim"];
                        if (!empty($bilgi["resim"]) && file_exists($dosya_yolu)) {
                            unlink($dosya_yolu);
                        }
                    }

                    $sorgu = $baglanti->prepare("DELETE FROM tbl_hakkimizda WHERE sira=?");
                    $sorgu->bind_param("i", $id);
                    $sorgu->execute();
                }
                header("location: hakkimizda_list.php");
                exit;
            } elseif ($islem == 'foto_sil' && isset($_GET['sira'])) {
                $sira = $_GET['sira'];

                $sorgu = $baglanti->prepare("SELECT resim FROM tbl_hakkimizda WHERE sira=?");
                $sorgu->bind_param("i", $sira);
                $sorgu->execute();
                $sonuc = $sorgu->get_result();
                if ($sonuc->num_rows > 0) {
                    $bilgi = $sonuc->fetch_assoc();
                    $dosya_yolu = "galeri/" . $bilgi["resim"];
                    if (!empty($bilgi["resim"]) && file_exists($dosya_yolu)) {
                        unlink($dosya_yolu);
                    }
                }

                $sorgu = $baglanti->prepare("UPDATE tbl_hakkimizda SET resim=NULL WHERE sira=?");
                $sorgu->bind_param("i", $sira);
                $sorgu->execute();

                header("location: hakkimizda_guncelle.php?id=" . $sira);
                exit;
            } elseif ($_GET['f_islem'] === 'foto_sil' && !empty($_GET['f_id'])) {
                $id = intval($_GET['f_id']);
                $sorgu = $baglanti->prepare("SELECT resim FROM tbl_hakkimizda WHERE sira=?");
                $sorgu->bind_param("i", $id);
                $sorgu->execute();
                $sonuc = $sorgu->get_result();

                if ($sonuc->num_rows > 0) {
                    $bilgi = $sonuc->fetch_assoc();
                    $dosya_yolu = "galeri/" . $bilgi['resim'];
                    if (file_exists($dosya_yolu)) {
                        unlink($dosya_yolu);
                    }
                    $sil_sorgu = $baglanti->prepare("UPDATE tbl_hakkimizda SET resim='' WHERE sira=?");
                    $sil_sorgu->bind_param("i", $id);
                    $sil_sorgu->execute();
                }
                header("Location: hakkimizda_guncelle.php?id=$id");
                exit;
            }
            ?>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
