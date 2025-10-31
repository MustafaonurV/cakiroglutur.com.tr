<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Slayt Güncelleme</h2> 
            <hr>

            <?php 
            if(!empty($_GET["sira"])){
                $g_sira = $_GET["sira"];

                $veriler = $baglanti->prepare("SELECT * FROM tbl_slider WHERE sira=?");
                $veriler->bind_param("s",$g_sira);
                $veriler->execute();
                $veri = $veriler->get_result();
                if($veri->num_rows > 0){
                    $bilgi = $veri->fetch_assoc();
                    $v_ust_yazi = $bilgi["ust_yazi"];
                    $v_alt_yazi = $bilgi["alt_yazi"];
                    $v_fotograf = $bilgi["fotograf"];
                }
            }
            ?>

            <form action="slider_kayit.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Slayt Üst Yazı</label>
                    <input type="text" maxlength="150" name="f_ust_yazi" value="<?=$v_ust_yazi?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Slayt Alt Yazı</label>
                    <input type="text" maxlength="150" name="f_alt_yazi" value="<?=$v_alt_yazi?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Slayt Fotoğrafı</label>
                    <input type="file" name="f_fotograf" class="form-control" onchange="previewImage(event)">
                    <div style="position: relative; display: inline-block;" class="mt-2">
                        <img id="preview" src="galeri/<?=$v_fotograf?>" width="100" style="border: 2px solid #000;">
                        <?php if (!empty($v_fotograf)): ?>
                            <a href="slider_kayit.php?f_islem=foto_sil&sira=<?=$g_sira?>&redirect=slider_guncelle.php?sira=<?=$g_sira?>" 
                               style="position: absolute; top: 0; right: 0; color: red; background-color: white; padding: 2px;"
                               onclick="return confirm('Resmi silmek istediğinize emin misiniz?');">
                                <i class="bi bi-trash"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <input type="hidden" name="f_sira" required value="<?=$g_sira?>">
                <input type="hidden" name="f_islem" required value="guncelleme">
                <button class="btn btn-primary">Güncelle</button>
            </form>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
</script>
</body>
</html>
