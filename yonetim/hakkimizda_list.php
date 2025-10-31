<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Hakkımızda Bölümü</h2>
            <hr>
            <table class="table table-striped">
                <tbody>
                    <?php
                        $veriler = $baglanti->prepare("SELECT * FROM tbl_hakkimizda");
                        $veriler->execute();
                        $veri = $veriler->get_result();

                        if($veri->num_rows > 0){
                            while($bilgi = $veri->fetch_assoc()){ ?>
                                <tr>
                                    <td><strong>Başlık:</strong></td>
                                    <td><?=$bilgi["baslik"]?></td>
                                    
                                </tr>
                                <tr>
                                    <td><strong>Başlığın Metni:</strong></td>
                                    <td><?=$bilgi["baslik_metin"]?></td>
                                </tr>
                                <tr>
                                    <td><strong>İkinci Başlık:</strong></td>
                                    <td><?=$bilgi["baslik_iki"]?></td>
                                </tr>
                                <tr>
                                    <td><strong>İkinci Başlığın Metni:</strong></td>
                                    <td><?=$bilgi["baslik_iki_metin"]?></td>
                                </tr>
                                <tr>
                                    <td><strong>Üçüncü Başlık:</strong></td>
                                    <td><?=$bilgi["baslik_uc"]?></td>
                                </tr>
                                <tr>
                                    <td><strong>Üçüncü Başlığın Metni:</strong></td>
                                    <td><?=$bilgi["baslik_uc_metin"]?></td>
                                </tr>
                                <tr>
                                    <td><strong>Resim:</strong></td>
                                    <td>
                                        <img src="galeri/<?=$bilgi["resim"]?>" width="100" style="border: 2px solid #000;">
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-center">
                                        <a href="hakkimizda_guncelle.php?id=<?=($bilgi["sira"])?>">
                                            <i class="bi bi-pencil-square" style="font-size: 1.5rem;"></i>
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
