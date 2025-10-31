<?php

include "baglanti.php";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body style="background: linear-gradient( #4facfe, #00f2fe); color: white;">
    <div class="d-flex justify-content-center align-items-center vh-100">
        <form action="kontrol.php" class="p-4 border rounded" method="POST" style="width: 400px;">
            <h2 class="text-center">Çakıroğlu Tur</h2>
            <hr>
            <h3 class="text-center">Yönetim Paneli</h3>
            <br>
            <?php 
             if(!empty($_SESSION["uyari"])){
                echo $_SESSION["uyari"];
                $_SESSION["uyari"] = "";
             }
            
            ?>


            <div class="mb-3">
                <input type="text" name="f_ad" class="form-control" placeholder="Kullanıcı Adı" required>
            </div>
            <div class="mb-3">
                <input type="password" name="f_sifre" class="form-control" placeholder="Şifre" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Giriş Yap</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>