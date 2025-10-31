<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Başlık Güncelle</h2> 
            <hr>

            <?php
            if (isset($_GET['sira'])) {
                $sira = intval($_GET['sira']);
                $sorgu = $baglanti->prepare("SELECT buyuk_baslik, kucuk_baslik FROM tbl_galeri_baslik WHERE sira = ?");
                $sorgu->bind_param("i", $sira);
                $sorgu->execute();
                $sonuc = $sorgu->get_result()->fetch_assoc();
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $buyuk_baslik = $_POST['buyuk_baslik'];
                $kucuk_baslik = $_POST['kucuk_baslik'];

                $guncelle = $baglanti->prepare("UPDATE tbl_galeri_baslik SET buyuk_baslik = ?, kucuk_baslik = ? WHERE sira = ?");
                $guncelle->bind_param("ssi", $buyuk_baslik, $kucuk_baslik, $sira);
                if ($guncelle->execute()) {
                    header("Location: galeri_baslik.php");
                    exit;
                } else {
                    echo "Güncelleme sırasında bir hata oluştu.";
                }
            }
            ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Küçük Başlık</label>
                    <input type="text" maxlength="50" name="kucuk_baslik" value="<?=$sonuc['kucuk_baslik']?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Büyük Başlık</label>
                    <input type="text" maxlength="50" name="buyuk_baslik" value="<?=$sonuc['buyuk_baslik']?>" required class="form-control">
                </div>
                <button class="btn btn-primary">Güncelle</button>
                <a href="galeri_baslik.php" class="btn btn-danger">İptal</a>
            </form>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
