<?php
include "baglanti.php";
include "header.php";
?>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Telefon Numarası Düzenleme</h2>
            <hr>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Telefon Numarası</th>
                        <th scope="col">Güncelle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $veriler = $baglanti->prepare("SELECT sira, tel_no FROM tbl_iletisim ORDER BY sira");
                        $veriler->execute();
                        $veri = $veriler->get_result();

                        if($veri->num_rows > 0){
                            while($bilgi = $veri->fetch_assoc()){ ?>
                                <tr>
                                    <td>+90 <?=$bilgi["tel_no"]?></td>
                                    <td>
                                        <a href="iletisim_guncelle.php?sira=<?=$bilgi['sira']?>" class="btn btn-primary btn-sm">
                                            <i class="bi bi-pencil-square"></i> Güncelle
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
