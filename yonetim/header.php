<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli</title>
    <link rel="icon" href="logo1.png" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <style>
        body {
            font-family: Georgia, serif;
        }
        .bgplan {
            color: white;
            padding: 15px;
        }
        .sol_menuler {
            min-height: 100vh;
            background-color: #f8f9fa;
            padding: 15px;
        }
        .orta_alan {
            padding: 20px;
        }
        .logo {
            max-width: 100px;
            margin-right: 10px;
        }
        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 10px 150px;
        }
        .header-container h1 {
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid bgplan" style="background-color: #f8f9fa;">
        <div class="header-container">
         
            <div class="d-flex align-items-center">
                <img src="logo1.png" alt="Logo" class="logo">
                <h3 class="text-center"><a style="text-decoration: none; color: black; margin-left: 50px;" href="main.php">Çakıroğlu Tur - Yönetim Paneli</a></h1>
            </div>
            <button class="btn btn-danger cik">Çıkış</button>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.cik').click(function() {
                $.post('cikis.php', function() {
                    window.location.href = 'index.php';
                });
            });
        });
    </script>

</body>
</html>
