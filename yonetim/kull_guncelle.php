<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Kullanıcı Güncelleme</h2> 
            <hr>

            <?php 
            if(!empty($_GET["sira"])){
                $g_sira = $_GET["sira"];

                $veriler = $baglanti->prepare("SELECT * FROM tbl_kullanici WHERE sira=?");
                $veriler->bind_param("s",$g_sira);
                $veriler->execute();
                $veri = $veriler->get_result();
                if($veri->num_rows > 0){
                    $bilgi = $veri->fetch_assoc();
                    $v_isim = $bilgi["isim"];
                    $v_ad = $bilgi["k_ad"];
                    $v_sifre = $bilgi["k_sifre"];
                    $v_yetki = $bilgi["yetki"];
                }
            }
            ?>

            <form action="kull_kayit.php" method="post">

                <div class="mb-3">
                    <label class="form-label">İsim</label>
                    <input type="text" name="f_isim" value="<?=$v_isim?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kullanıcı Adı</label>
                    <input type="text" name="f_ad" value="<?=$v_ad?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kullanıcı Şifresi</label>
                    <input type="password" name="f_sifre" value="<?=$v_sifre?>" required class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Yetki</label>
                    <select class="form-select" required name="f_yetki">
                        <option value="">Seçiniz</option>
                        <option <?=($v_yetki=='yonetici')?'selected':''?> value="yonetici">Yönetici</option>
                        <option <?=($v_yetki=='mudur')?'selected':''?> value="mudur">Müdür</option>
                        <option <?=($v_yetki=='person')?'selected':''?> value="person">Personel</option>
                    </select>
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
</body>
</html>
