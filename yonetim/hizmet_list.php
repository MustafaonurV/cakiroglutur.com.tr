<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Hizmetler Listeleme</h2>
            <hr>
            <table class="table table-striped">
                <tbody>
                    <?php
                        $veriler = $baglanti->prepare("SELECT * FROM tbl_hizmet");
                        $veriler->execute();
                        $veri = $veriler->get_result();

                        if($veri->num_rows > 0){
                            while($bilgi = $veri->fetch_assoc()){ ?>
                                <tr>
                                    <td><strong>Hizmet Adı:</strong></td>
                                    <td><?=$bilgi["hizmet_adi"]?></td>
                                </tr>
                                <tr>
                                    <td><strong>Hizmet Açıklama:</strong></td>
                                    <td><?=$bilgi["hizmet_aciklama"]?></td>
                                </tr>
                                <tr>
                                    <td><strong>Hizmet İkon:</strong></td>
                                    <td>
                                        <?php if (!empty($bilgi["hizmet_ikon"])): ?>
                                            <img src="<?=$bilgi["hizmet_ikon"]?>" alt="Hizmet İkon" class="svg-icon" style="width: 30px; height: 30px; object-fit: contain;">
                                        <?php else: ?>
                                            <span>İkon bulunamadı</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-center">
                                        <a href="hizmet_guncelle.php?id=<?=($bilgi["sira"])?>">
                                            <i class="bi bi-pencil-square" style="font-size: 1.5rem;"></i>
                                        </a>
                                        <a href="hizmet_kayit.php?f_islem=silme&id=<?=($bilgi["sira"])?>" 
                                           onclick="return confirm('Kaydı silmek istediğinize emin misiniz?')" 
                                           style="position: relative; display: inline-block; color: red; background-color: white; padding: 2px;">
                                            <i class="bi bi-trash" style="font-size: 1.5rem;"></i>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2"></td>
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
