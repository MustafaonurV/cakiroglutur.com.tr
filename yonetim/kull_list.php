<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Kullanıcı Listesi</h2>
            <br>
            <hr>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Sıra No</th>
                        <th scope="col">İsim</th>
                        <th scope="col">Kullanıcı Adı</th>
                        <th scope="col">Kullanıcı Şifresi</th>
                        <th scope="col">Yetki</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $veriler = $baglanti->prepare("SELECT * FROM tbl_kullanici");
                        $veriler->execute();
                        $veri = $veriler->get_result();

                        if($veri->num_rows > 0){
                            while($bilgi = $veri->fetch_assoc()){ ?>
                                <tr>
                                    <th scope="row"><?=$bilgi["sira"]?></th>
                                    <td><?=$bilgi["isim"]?></td>
                                    <td><?=$bilgi["k_ad"]?></td>
                                    <td><?=$bilgi["k_sifre"]?></td>
                                    <td><?=$bilgi["yetki"]?></td>
                                    <td class="fs-4">
                                        <a href="kull_guncelle.php?sira=<?=$bilgi["sira"]?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="kull_kayit.php?f_islem=silme&sira=<?=$bilgi["sira"]?>">
                                            <i style="color: red;" class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
