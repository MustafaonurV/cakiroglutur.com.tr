<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Slayt Listesi</h2>
            <hr>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Sıra</th>
                        <th scope="col">Üst Yazı</th>
                        <th scope="col">Alt Yazı</th>
                        <th scope="col">Fotoğraf</th>
                        <th scope="col">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $veriler = $baglanti->prepare("SELECT * FROM tbl_slider");
                        $veriler->execute();
                        $veri = $veriler->get_result();

                        if($veri->num_rows > 0){
                            while($bilgi = $veri->fetch_assoc()){ ?>
                                <tr>
                                    <th scope="row"><?=$bilgi["sira"]?></th>
                                    <td><?=$bilgi["ust_yazi"]?></td>
                                    <td><?=$bilgi["alt_yazi"]?></td>
                                    <td>
                                        <div style="position: relative; display: inline-block;">
                                            <img src="galeri/<?=$bilgi["fotograf"]?>" width="100" style="border: 2px solid #000;">
                                            <?php if (!empty($bilgi["fotograf"])): ?>
                                                <a href="slider_kayit.php?f_islem=foto_sil&sira=<?=$bilgi["sira"]?>" 
                                                   onclick="return confirm('Resmi silmek istediğinize emin misiniz?')" 
                                                   style="position: absolute; top: 0; right: 0; color: red; background-color: white; padding: 2px;">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="fs-4">
                                        <a href="slider_guncelle.php?sira=<?=$bilgi["sira"]?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="slider_kayit.php?f_islem=silme&sira=<?=$bilgi["sira"]?>" 
                                           onclick="return confirm('Resmi silmek istediğinize emin misiniz?')">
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
