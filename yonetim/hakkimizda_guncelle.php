<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Hakkımızda Güncelleme</h2> 
            <hr>

            <?php 
            if (!empty($_GET["id"])) {
                $g_id = $_GET["id"];

                $veriler = $baglanti->prepare("SELECT * FROM tbl_hakkimizda WHERE sira=?");
                $veriler->bind_param("i", $g_id);
                $veriler->execute();
                $veri = $veriler->get_result();
                if ($veri->num_rows > 0) {
                    $bilgi = $veri->fetch_assoc();
                    $v_baslik = $bilgi["baslik"];
                    $v_baslik_metin = $bilgi["baslik_metin"];
                    $v_baslik_iki = $bilgi["baslik_iki"];
                    $v_baslik_iki_metin = $bilgi["baslik_iki_metin"];
                    $v_baslik_uc = $bilgi["baslik_uc"];
                    $v_baslik_uc_metin = $bilgi["baslik_uc_metin"];
                    $v_resim = $bilgi["resim"];
                }
            }
            ?>

            <form action="hakkimizda_kayit.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Başlık</label>
                    <input type="text" maxlength="50" name="f_baslik" value="<?=$v_baslik?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Başlık Metni</label>
                    <textarea name="f_baslik_metin" required class="form-control" rows="3"><?=$v_baslik_metin?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">İkinci Başlık</label>
                    <input type="text" maxlength="50" name="f_baslik_iki" value="<?=$v_baslik_iki?>" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">İkinci Başlık Metni</label>
                    <textarea name="f_baslik_iki_metin" class="form-control" rows="3"><?=$v_baslik_iki_metin?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Üçüncü Başlık</label>
                    <input type="text" maxlength="50" name="f_baslik_uc" value="<?=$v_baslik_uc?>" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Üçüncü Başlık Metni</label>
                    <textarea name="f_baslik_uc_metin" class="form-control" rows="3"><?=$v_baslik_uc_metin?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Resim</label>
                    <input type="file" name="f_fotograf" class="form-control" onchange="previewImage(event)">
                    <div style="position: relative; display: inline-block;" class="mt-2">
                        <img id="preview" src="<?= !empty($v_resim) ? 'galeri/' . $v_resim : '#' ?>" 
                             width="100" style="border: 2px solid #000; <?= empty($v_resim) ? 'display: none;' : '' ?>">
                        <?php if (!empty($v_resim)): ?>
                            <a href="hakkimizda_kayit.php?f_islem=foto_sil&sira=<?=$g_id?>" 
                               style="position: absolute; top: 0; right: 0; color: red; background-color: white; padding: 2px;" 
                               onclick="return confirm('Resmi silmek istediğinize emin misiniz?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    <input type="hidden" name="f_existing_fotograf" value="<?= $v_resim ?>">
                </div>

                <input type="hidden" name="f_id" required value="<?=$g_id?>">
                <input type="hidden" name="f_islem" required value="guncelleme">
                <button class="btn btn-primary" type="submit">Güncelle</button>
            </form>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.src = '#';
        preview.style.display = 'none';
    }
}
</script>
</body>
</html>
