<?php include "baglanti.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çakıroğlu Tur</title>
    <link rel="icon" href="img/logo1.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;700&display=swap">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <header class="baslik">
        <div class="logo">
            <a href="#"><img src="img/logo1.png" alt="Logo"></a>
        </div>
        <div class="telefon">
            <?php
            $veriler = $baglanti->prepare("SELECT sira, tel_no FROM tbl_iletisim ORDER BY sira");
            $veriler->execute();
            $veri = $veriler->get_result();

            if($veri->num_rows > 0){
                while($bilgi = $veri->fetch_assoc()){ ?>
                    <a href="tel:+90<?=$bilgi["tel_no"]?>">
                        <i class="fas fa-phone-alt" style="color: blue;"></i>
                        <p style="margin-left: 8px;">+90 <?=$bilgi["tel_no"]?></p>
                    </a>
                <?php }
            }
            ?>
        </div>
    </header>
    
    <div class="icerik">
        <div class="owl-carousel owl-theme">
            <?php
            $veriler = $baglanti->prepare("SELECT * FROM tbl_slider");
            $veriler->execute();
            $veri = $veriler->get_result();

            if ($veri->num_rows > 0) {
                while ($bilgi = $veri->fetch_assoc()) { 
                    $imagePath = "yonetim/galeri/" . $bilgi["fotograf"];
                    ?>
                    <div class="oge">
                        <img src="<?=$imagePath?>" alt="Slide <?=$bilgi["sira"]?>">
                        <div class="oge-icerik">
                            <h3><?=$bilgi["ust_yazi"]?></h3>
                            <h2><?=$bilgi["alt_yazi"]?></h2>
                        </div>
                    </div>
                    <?php
                }
            } ?>
        </div>
        <div class="cizgi"></div>
        <div class="biz-kimiz" id="biz-kimiz">
            <?php
            $veriler = $baglanti->prepare("SELECT * FROM tbl_hakkimizda");
            $veriler->execute();
            $veri = $veriler->get_result();

            if ($veri->num_rows > 0) {
                while ($bilgi = $veri->fetch_assoc()) { ?>
                    <img src="yonetim/galeri/<?=$bilgi["resim"]?>" alt="<?=$bilgi["baslik"]?>" onclick="openModal(this)">
                    <div class="biz-kimiz-metin">
                        <h2><?=$bilgi["baslik"]?></h2>
                        <p><?=$bilgi["baslik_metin"]?></p>
                        <h3><?=$bilgi["baslik_iki"]?></h3>
                        <p><?=$bilgi["baslik_iki_metin"]?></p>
                        <h3><?=$bilgi["baslik_uc"]?></h3>
                        <p><?=$bilgi["baslik_uc_metin"]?></p>
                    </div>
                <?php }
            } ?>
        </div>
        <div class="cizgi"></div>
        <div class="hizmetler" id="hizmetler">
            <h2>Hizmetlerimiz</h2>
            <?php
            $veriler = $baglanti->prepare("SELECT * FROM tbl_hizmet");
            $veriler->execute();
            $veri = $veriler->get_result();

            if ($veri->num_rows > 0) {
                while ($bilgi = $veri->fetch_assoc()) { ?>
                    <div class="hizmet">
                        <?php 
                        $ikonPath = !empty($bilgi["hizmet_ikon"]) ? "yonetim/" . $bilgi["hizmet_ikon"] : null; 
                        ?>
                        <?php if (!empty($ikonPath) && file_exists($ikonPath)): ?>
                            <img src="<?=$ikonPath?>" alt="Hizmet İkon" class="svg-icon" style="width: 30px; height: 30px; object-fit: contain;">
                        <?php else: ?>
                            <i class="fas fa-question-circle"></i>
                        <?php endif; ?>
                        <h3><?=$bilgi["hizmet_adi"]?></h3>
                        <p><?=$bilgi["hizmet_aciklama"]?></p>
                    </div>
                <?php }
            } ?>
        </div>
        <div class="cizgi"></div>
        <div class="galeri" id="galeri">
            <?php
            $veriler = $baglanti->prepare("SELECT sira, buyuk_baslik, kucuk_baslik FROM tbl_galeri_baslik ORDER BY sira");
            $veriler->execute();
            $veri = $veriler->get_result();

            if($veri->num_rows > 0){
                while($bilgi = $veri->fetch_assoc()){ ?>
                    <h3><?=$bilgi["kucuk_baslik"]?></h3>
                    <h2><?=$bilgi["buyuk_baslik"]?></h2>
                <?php }
            }
            ?>
            <div class="row">
            <?php
            $veriler = $baglanti->prepare("SELECT gorsel FROM tbl_foto_galeri ORDER BY sira ASC");
            $veriler->execute();
            $veri = $veriler->get_result();

            if($veri->num_rows > 0){
                while($bilgi = $veri->fetch_assoc()){ ?>
                    <div class="col-md-3 mb-4">
                        <div class="foto" style="position: relative;">
                            <img src="yonetim/galeri/<?=$bilgi["gorsel"]?>" class="card-img-top" alt="Galeri Görseli" onclick="openModal(this)">
                        </div>
                    </div>
                <?php }
            }
            ?>
            </div>
        </div>
    </div>

    <div id="myModal" class="modal">
        <span class="kapat" onclick="closeModal()">×</span>
        <img class="modal-icerik" id="img01">
    </div>

    <div class="container">
        <footer class="py-3 my-4">
            <ul class="nav justify-content-center border-bottom pb-3 mb-3">
                <li class="gezinti-oge"><a href="#biz-kimiz" class="nav-link px-2 text-body-secondary" style="color: black; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">Biz Kimiz?</a></li>
                <li class="gezinti-oge"><a href="#hizmetler" class="nav-link px-2 text-body-secondary" style="color: black; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">Hizmetlerimiz</a></li>
                <li class="gezinti-oge"><span class="nav-link px-2 text-body-secondary" style="color: black; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">|</span></li>
                <li class="gezinti-oge">
                    <?php
                    $veriler = $baglanti->prepare("SELECT sira, tel_no FROM tbl_iletisim ORDER BY sira");
                    $veriler->execute();
                    $veri = $veriler->get_result();

                    if($veri->num_rows > 0){
                        while($bilgi = $veri->fetch_assoc()){ ?>
                            <a href="tel:+90<?=$bilgi["tel_no"]?>" class="nav-link px-2 text-body-secondary" style="color: black; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fas fa-phone-alt" style="color: blue;"></i> +90 <?=$bilgi["tel_no"]?>
                            </a>
                        <?php }
                    }
                    ?>
                </li>
            </ul>
            <p class="text-center text-body-secondary">© 2025 Çakıroğlu Tur. Tüm hakları saklıdır.</p>
        </footer>
    </div>

    <button class="yukari-kaydir" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function(){
            $(".owl-carousel").owlCarousel({
                loop: true,
                margin: 0,
                nav: true,
                items: 1
            });

            $(window).scroll(function() {
                if ($(this).scrollTop() > 100) {
                    $('.yukari-kaydir').fadeIn();
                } else {
                    $('.yukari-kaydir').fadeOut();
                }
            });

            $('a[href^="#"]').on('click', function(event) {
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    event.preventDefault();
                    $('html, body').stop().animate({
                        scrollTop: target.offset().top
                    }, 1000);
                }
            });
        });

        function openModal(element) {
            var modal = document.getElementById("myModal");
            var modalImg = document.getElementById("img01");
            modal.style.display = "block";
            modalImg.src = element.src;
        }

        function closeModal() {
            var modal = document.getElementById("myModal");
            modal.style.display = "none";
        }

        function scrollToTop() {
            $('html, body').animate({ scrollTop: 0 }, 'slow');
        }
    </script>
</body>
</html>