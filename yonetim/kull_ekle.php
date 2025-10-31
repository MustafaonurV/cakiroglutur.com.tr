<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>

        <div class="col-md-9 orta_alan">
            <h2>Kullanıcı Ekleme Sayfası</h2>
            <hr>

            <form action="kull_kayit.php" method="post">

                <div class="mb-3">
                    <label class="form-label">İsim</label>
                    <input type="text" name="f_isim" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kullanıcı Adı</label>
                    <input type="text" name="f_ad" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kullanıcı Şifresi</label>
                    <input type="password" name="f_sifre" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Yetki</label>
                    <select class="form-select" required name="f_yetki">
                        <option value="">Seçiniz</option>
                        <option value="yonetici">Yönetici</option>
                        <option value="mudur">Müdür</option>
                        <option value="person">Personel</option>
                    </select>
                </div>
                <input type="hidden" name="f_islem" required value="ekleme">
                <button class="btn btn-success">Ekle</button>
            </form>
   
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
