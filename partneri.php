<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic usluga1</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <div class="header">
        <img class="img-fluid studio" src="slike/headerpuzzle.jpg">
    </div>




<?php 
        include '1navbar.php';
?>
<?php
        include 'kursor.php';
?>



<script>
    document.addEventListener("DOMContentLoaded", function() {
        var aktivan = document.querySelectorAll('.navbar-nav .nav-link');
        aktivan.forEach(function(dodaj) {
            if (dodaj.innerText.trim() === 'Partneri') {
                dodaj.classList.add('active');
            }
        });
    });
</script>





<div class="sponsor-section container">
    <h1 class="heading">Glavni sponzori</h1>
    <div class="row">
        <div class="col-md-4">
            <a href="https://www.idjvideos.com">
                <div class="sponsor-card">
                    <img src="logos/sponzor1.jpg" alt="IDJVideos">
                    <h3>IDJVideos</h3>
                    <p>IDJVideos je vodeća muzička produkcija u regionu, poznata po svojim vrhunskim video klipovima.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="https://www.mts.rs">
                <div class="sponsor-card">
                    <img src="logos/sponzor2.jpg" alt="MTS">
                    <h3>MTS</h3>
                    <p>MTS je vodeći telekomunikacioni operater u Srbiji, koji pruža širok spektar usluga.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="https://www.levi9.com">
                <div class="sponsor-card">
                    <img src="logos/sponzor3.jpg" alt="Levi9">
                    <h3>Levi9</h3>
                    <p>Levi9 je softverska kompanija koja pruža visokokvalitetna rešenja za različite industrije.</p>
                </div>
            </a>
        </div>
    </div>
</div>












<div class="container-fluid partner-section dark">
<style>
    .partner-section {
        border: none !important;
    }
</style>
    <h1 class="heading" style="text-align: center;">
        Ostali partneri
    </h1>
    <div class="partners">
        <img src="logos2/3m.png">
        <img src="logos2/barstool-store.png">
        <img src="logos2/budweiser.png">
        <img src="logos2/buzzfeed.png">
        <img src="logos2/forbes.png">
        <img src="logos2/macys.png">
        <img src="logos2/menshealth.png">
        <img src="logos2/mrbeast.png">
    </div>
    <div class="partners">
        <img src="logos2/3m.png">
        <img src="logos2/barstool-store.png">
        <img src="logos2/budweiser.png">
        <img src="logos2/buzzfeed.png">
        <img src="logos2/forbes.png">
        <img src="logos2/macys.png">
        <img src="logos2/menshealth.png">
        <img src="logos2/mrbeast.png">
    </div>
</div>


<?php
        include "ytlogin.php";
?>


<?php
        include 'dark2.php';
?>






<?php
        include '1footer.php';
?>