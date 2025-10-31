<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Hizmet Güncelleme</h2> 
            <hr>

            <?php 
            if (!empty($_GET["id"])) {
                $g_id = $_GET["id"];

                $veriler = $baglanti->prepare("SELECT * FROM tbl_hizmet WHERE sira=?");
                $veriler->bind_param("i", $g_id);
                $veriler->execute();
                $veri = $veriler->get_result();
                if ($veri->num_rows > 0) {
                    $bilgi = $veri->fetch_assoc();
                    $v_hizmet_adi = $bilgi["hizmet_adi"];
                    $v_hizmet_aciklama = $bilgi["hizmet_aciklama"];
                    $v_hizmet_ikon = $bilgi["hizmet_ikon"];
                }
            }
            ?>

            <form action="hizmet_kayit.php" method="post">

                <div class="mb-3">
                    <label class="form-label">Hizmet Adı</label>
                    <input type="text" maxlength="50" name="f_hizmet_adi" value="<?=$v_hizmet_adi?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hizmet Açıklama</label>
                    <textarea name="f_hizmet_aciklama" maxlength="255" required class="form-control" rows="3"><?=$v_hizmet_aciklama?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Hizmet İkonu</label>
                    <div class="icon-selector d-flex align-items-center">
                        <button type="button" class="btn btn-outline-primary me-3" data-bs-toggle="modal" data-bs-target="#iconModal">
                            İkon Seç
                        </button>
                        <input type="hidden" name="f_hizmet_ikon" id="selectedIcon" value="<?=$v_hizmet_ikon?>">
                        <div id="selectedIconPreview" class="icon-preview">
                            <?php if (!empty($v_hizmet_ikon)): ?>
                                <img src="<?=$v_hizmet_ikon?>" alt="Selected Icon" class="svg-icon">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="f_id" required value="<?=$g_id?>">
                <input type="hidden" name="f_islem" required value="guncelleme">
                <button class="btn btn-primary" type="submit">Güncelle</button>
            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="iconModal" tabindex="-1" aria-labelledby="iconModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="iconModalLabel">İkon Seç</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="icon-grid">
                    <?php
                    $iconDir = __DIR__ . '/icons-main/icons';
                    if (is_dir($iconDir)) {
                        $pngFiles = array_diff(scandir($iconDir), ['.', '..']);
                        if (!empty($pngFiles)) {
                            foreach ($pngFiles as $pngFile) {
                                $filePath = 'icons-main/icons/' . $pngFile;
                                if (pathinfo($filePath, PATHINFO_EXTENSION) === 'png') {
                                    echo "<span class='icon-item' data-icon='$filePath'><img src='$filePath' alt='$pngFile' class='svg-icon'></span>";
                                }
                            }
                        } else {
                            echo "<p>PNG ikon dosyası bulunamadı. Lütfen ikon klasörünü kontrol edin.</p>";
                        }
                    } else {
                        echo "<p>İkon klasörü bulunamadı: $iconDir</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.icon-item').forEach(item => {
    item.addEventListener('click', function () {
        const selectedIcon = this.getAttribute('data-icon');
        document.getElementById('selectedIcon').value = selectedIcon;
        document.getElementById('selectedIconPreview').innerHTML = `<img src="${selectedIcon}" alt="Selected Icon" class="svg-icon">`;
        const modal = bootstrap.Modal.getInstance(document.getElementById('iconModal'));
        modal.hide();
    });
});
</script>

<style>
.icon-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.icon-item {
    cursor: pointer;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    text-align: center;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.icon-item:hover {
    background-color: #f0f0f0;
}
.svg-icon {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.icon-preview img {
    width: 30px;
    height: 30px;
    object-fit: contain;
}
</style>
</body>
</html>
