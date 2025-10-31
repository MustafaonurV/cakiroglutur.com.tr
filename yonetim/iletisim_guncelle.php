<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Telefon Numarası Güncelle</h2> 
            <hr>

            <?php
            if (isset($_GET['sira'])) {
                $sira = intval($_GET['sira']);
                $sorgu = $baglanti->prepare("SELECT tel_no FROM tbl_iletisim WHERE sira = ?");
                $sorgu->bind_param("i", $sira);
                $sorgu->execute();
                $sonuc = $sorgu->get_result()->fetch_assoc();
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $tel_no = $_POST['tel_no'];

                $guncelle = $baglanti->prepare("UPDATE tbl_iletisim SET tel_no = ? WHERE sira = ?");
                $guncelle->bind_param("si", $tel_no, $sira);
                if ($guncelle->execute()) {
                    header("Location: iletisim_tel.php");
                    exit;
                } else {
                    echo "Güncelleme sırasında bir hata oluştu.";
                }
            }
            ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Telefon Numarası</label>
                    <input type="number" maxlength="10" name="tel_no" value="<?=$sonuc['tel_no']?>" required class="form-control">
                </div>
                <button class="btn btn-primary">Güncelle</button>
                <a href="iletisim_tel.php" class="btn btn-danger">İptal</a>
            </form>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
