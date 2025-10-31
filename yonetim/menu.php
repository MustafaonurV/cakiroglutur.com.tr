<?php
include "baglanti.php";

if($_SESSION["yonetici"] == 1){
  
}else{
    $_SESSION["uyari"] = "Bu sayfayı görüntüleme yetkiniz yok!";
    header("Location: index.php");
    die;
}


?>


<div class="col-md-3 sol_menuler" style="background-color: black;">
    <div class="accordion" id="menuAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                <i class="bi bi-people"> Kullanıcı Paneli</i> 
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#menuAccordion">
                <div class="accordion-body" style="background-color: #00a8ff;">
                    <ul class="list-group" style="cursor: pointer;">
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="kull_list.php"><i class="bi bi-person-lines-fill"> Kullanıcı Listesi</i></a></li>
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="kull_ekle.php"><i class="bi bi-person-fill-add"> Kullanıcı Ekle</i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <br>
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                <i class="bi bi-newspaper"> Haber Modülü</i> 
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#menuAccordion">
                <div class="accordion-body" style="background-color: yellow;">
                    <ul class="list-group" style="cursor: pointer;">
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="slider_list.php"><i class="bi bi-list"> Slayt Listesi</i></a></li>
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="slider_ekle.php"><i class="bi bi-plus-square"> Slayt Ekle</i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <br>
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFive">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                <i class="bi bi-newspaper"> Hizmetler Modülü</i> 
                </button>
            </h2>
            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#menuAccordion">
                <div class="accordion-body" style="background-color: brown;">
                    <ul class="list-group" style="cursor: pointer;">
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="hizmet_list.php"><i class="bi bi-list"> Hizmetler Listesi</i></a></li>
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="hizmet_ekle.php"><i class="bi bi-plus-square"> Hizmet Ekle</i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <br>
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                <i class="bi bi-newspaper"> Foto Galeri Modülü</i>
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#menuAccordion">
                <div class="accordion-body" style="background-color: red;">
                    <ul class="list-group" style="cursor: pointer;">
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="galeri_list.php"><i class="bi bi-list"> Galeri Fotoğrafları</i></a></li>
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="galeri_baslik.php"><i class="bi bi-list"> Galeri Başlıkları</i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <br>
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                <i class="bi bi-newspaper"> İçerik Modülü</i> 
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#menuAccordion">
                <div class="accordion-body" style="background-color: green;">
                    <ul class="list-group" style="cursor: pointer;">
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="hakkimizda_list.php"><i class="bi bi-list"> Hakkımızda Bölümü</i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <br>
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingSix">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                <i class="bi bi-newspaper"> İletişim Modülü</i> 
                </button>
            </h2>
            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#menuAccordion">
                <div class="accordion-body" style="background-color: orange;">
                    <ul class="list-group" style="cursor: pointer;">
                        <li class="list-group-item"><a style="text-decoration: none; color: black;" href="iletisim_tel.php"><i class="bi bi-list"> Telefon Numarası Düzenle</i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
