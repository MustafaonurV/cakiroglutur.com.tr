<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>

        <div class="col-md-9 orta_alan">
            <h2>Hizmet Ekleme Sayfası</h2>
            <hr>

            <form action="hizmet_kayit.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Hizmet Adı</label>
                    <input type="text" maxlength="50" name="f_hizmet_adi" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hizmet Açıklama</label>
                    <textarea name="f_hizmet_aciklama" maxlength="255" required class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Hizmet İkonu</label>
                    <div class="icon-selector d-flex align-items-center">
                        <button type="button" class="btn btn-outline-primary me-3" data-bs-toggle="modal" data-bs-target="#iconModal">
                            İkon Seç
                        </button>
                        <input type="hidden" name="f_hizmet_ikon" id="selectedIcon">
                        <div id="selectedIconPreview" class="icon-preview"></div>
                    </div>
                </div>
                <input type="hidden" name="f_islem" value="ekleme">
                <button class="btn btn-success">Ekle</button>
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
</body>
</html>
