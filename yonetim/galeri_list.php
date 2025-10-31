<?php
include "baglanti.php";
include "header.php";
?>

<style>
    .card {
        width: 100%;
        height: 250px;
        overflow: hidden;
    }
    .card-img-top {
        width: 100%;
        height: 100%;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <?php include "menu.php"; ?>
        
        <div class="col-md-9 orta_alan">
            <h2>Fotoğraf Galerisi</h2>
            <hr>
            <div class="row">
                <?php
                    $veriler = $baglanti->prepare("SELECT gorsel FROM tbl_foto_galeri ORDER BY sira ASC");
                    $veriler->execute();
                    $veri = $veriler->get_result();

                    if($veri->num_rows > 0){
                        while($bilgi = $veri->fetch_assoc()){ ?>
                            <div class="col-md-3 mb-4">
                                <div class="card" style="position: relative;">
                                    <img src="galeri/<?=$bilgi["gorsel"]?>" class="card-img-top" alt="Galeri Görseli">
                                    <a href="galeri_kayit.php?f_islem=silme&gorsel=<?=$bilgi["gorsel"]?>" 
                                       onclick="return confirm('Fotoğrafı silmek istediğinize emin misiniz?')" 
                                       style="position: absolute; top: 0; right: 0; color: red; background-color: white; padding: 5px;">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php
                        }
                    } else {
                        echo "<p>Henüz fotoğraf eklenmedi.</p>";
                    }
                ?>
            </div>
            <div class="row">
                <button id="fotoEkleBtn" class="btn btn-primary btn-sm w-auto">Fotoğraf Ekle</button>
            </div>
            <div id="fotoEkleForm" class="mt-3" style="display: none;">
                <form action="galeri_kayit.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="f_islem" value="ekleme">
                    <div class="mb-3">
                        <label for="gorsel" class="form-label">Fotoğraf Seç:</label>
                        <input type="file" class="form-control" id="gorsel" name="gorsel" required>
                    </div>
                    <button type="submit" class="btn btn-success">Ekle</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const fotoEkleBtn = document.getElementById('fotoEkleBtn');
    const fotoEkleForm = document.getElementById('fotoEkleForm');

    fotoEkleBtn.addEventListener('click', () => {
        fotoEkleForm.style.display = fotoEkleForm.style.display === 'none' ? 'block' : 'none';
    });
</script>
</body>
</html>
