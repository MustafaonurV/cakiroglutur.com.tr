<?php 
include "baglanti.php";
include "header.php";

function convertSvgToPng($svgPath) {
    if (extension_loaded('imagick')) {
        $imagick = new Imagick();
        $imagick->setBackgroundColor(new ImagickPixel('transparent'));
        $imagick->readImage($svgPath);
        $imagick->setImageFormat("png32");

        $pngPath = str_replace('.svg', '.png', $svgPath);
        $imagick->writeImage($pngPath);
        $imagick->clear();
        $imagick->destroy();

        return $pngPath;
    } else {
        throw new Exception("Imagick extension is not installed.");
    }
}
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
                if (!empty($_POST["f_hizmet_adi"]) && !empty($_POST["f_hizmet_aciklama"])) {
                    $hizmet_adi = $_POST["f_hizmet_adi"];
                    $hizmet_aciklama = $_POST["f_hizmet_aciklama"];
                    $hizmet_ikon = $_POST["f_hizmet_ikon"] ?? null;

                    if (!empty($hizmet_ikon) && pathinfo($hizmet_ikon, PATHINFO_EXTENSION) === 'svg') {
                        $svgPath = __DIR__ . '/' . $hizmet_ikon;
                        $hizmet_ikon = convertSvgToPng($svgPath);
                    }

                    $sorgu = $baglanti->prepare("INSERT INTO tbl_hizmet (hizmet_adi, hizmet_aciklama, hizmet_ikon) VALUES (?, ?, ?)");
                    $sorgu->bind_param("sss", $hizmet_adi, $hizmet_aciklama, $hizmet_ikon);
                    $sorgu->execute();
                }
                header("location: hizmet_list.php");
                exit;
            } elseif ($islem == 'guncelleme') {
                if (!empty($_POST["f_id"]) && !empty($_POST["f_hizmet_adi"]) && !empty($_POST["f_hizmet_aciklama"])) {
                    $id = $_POST["f_id"];
                    $hizmet_adi = $_POST["f_hizmet_adi"];
                    $hizmet_aciklama = $_POST["f_hizmet_aciklama"];
                    $hizmet_ikon = $_POST["f_hizmet_ikon"] ?? null;

                    if (!empty($hizmet_ikon) && pathinfo($hizmet_ikon, PATHINFO_EXTENSION) === 'svg') {
                        $svgPath = __DIR__ . '/' . $hizmet_ikon;
                        $hizmet_ikon = convertSvgToPng($svgPath);
                    }

                    $sorgu = $baglanti->prepare("UPDATE tbl_hizmet SET hizmet_adi=?, hizmet_aciklama=?, hizmet_ikon=? WHERE sira=?");
                    $sorgu->bind_param("sssi", $hizmet_adi, $hizmet_aciklama, $hizmet_ikon, $id);
                    $sorgu->execute();
                }
                header("location: hizmet_list.php");
                exit;
            } elseif ($islem == 'silme') {
                if (!empty($_GET["id"])) {
                    $id = $_GET["id"];

                    $sorgu = $baglanti->prepare("DELETE FROM tbl_hizmet WHERE sira=?");
                    $sorgu->bind_param("i", $id);
                    $sorgu->execute();
                }
                header("location: hizmet_list.php");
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
