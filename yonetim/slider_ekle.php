<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>

        <div class="col-md-9 orta_alan">
            <h2>Slayt Ekleme Sayfası</h2>
            <hr>

            <form action="slider_kayit.php" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Slayt Üst Yazı</label>
                    <input type="text" maxlength="150" name="f_ust_yazi" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Slayt Alt Yazı</label>
                    <input type="text" maxlength="150" name="f_alt_yazi" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Slayt Fotoğrafı</label>
                    <input type="file" name="f_fotograf" required class="form-control" onchange="previewImage(event)">
                    <img id="preview" src="#" alt="Fotoğraf Önizleme" style="display:none; width: 100px; margin-top: 10px;">
                </div>
                <input type="hidden" name="f_islem" required value="ekleme">
                <button class="btn btn-success">Ekle</button>
            </form>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');
    const reader = new FileReader();

    reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
    };

    if (file) {
        reader.readAsDataURL(file);
    }
}
</script>
</body>
</html>
