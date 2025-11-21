<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic blog</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <div class="header">
        <img class="img-fluid studio" src="slike/headerblog.jpg">
    </div>







    <?php
        include "1navbar.php";
    ?>
    <?php
        include 'kursor.php';
?>

<?php
        include "ytlogin.php";
?>

<script>
        document.addEventListener("DOMContentLoaded", function() {
            var aktivan = document.querySelectorAll('.navbar-nav .nav-link');
            aktivan.forEach(function(dodaj) {
                if (dodaj.innerText === 'Blog') {
                    dodaj.classList.add('active');
                }
            });
        });
    </script>

<?php
        include 'dark2.php';
?>

<div class="container-fluid latest-blog-section dark" style="border: none;">
<style>
    .latest-blog-section {
        border: none !important;
    }
</style>
    <div class="container">
        <div class="row col-md-12 text-center">
            <h1 class="heading">
                Najnovije u blogu
            </h1>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="blog-entry">
                    <img src="slike/blog1.jpg" class="img-fluid">
                    <h4>Kako da izgledate savršeno na svakoj fotografiji?</h4>
                    <p class="entry-date">Objavljeno: 1. juna 2023. godine</p>
                    <p>Danas je fotografija postala sastavni deo našeg svakodnevnog života. Svi želimo da izgledamo dobro na fotografijama koje delimo na društvenim mrežama ili čuvamo kao uspomene.</p>
                    <a href="blog1.php" class="read-more-link">Opširnije</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="blog-entry">
                    <img src="slike/blog2.jpg" class="img-fluid">
                    <h4>Postprodukcija fotografija - Šta se dešava posle slikanja?</h4>
                    <p class="entry-date">Objavljeno: 17. marta 2023. godine</p>
                    <p>U današnje vreme, digitalna fotografija postala je jedna od najčešćih metoda beleženja trenutaka, događaja i sećanja. Kako bi se fotografije istakle, često se koristi proces</p>
                    <a href="blog2.php" class="read-more-link">Opširnije</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="blog-entry">
                    <img src="slike/blog3.jpg" class="img-fluid">
                    <h4>Veština Fotografisanja Venčanja - Kako zabeležiti ljubav?</h4>
                    <p class="entry-date">Objavljeno: 14. februara 2023. godine</p>
                    <p>Priprema za profesionalno fotografisanje venčanja zahteva više od tehničkog znanja o kamerama i osvetljenju. To je umetnost koja zahteva osetljivost prema trenucima punim emocija, sposobnost</p>
                    <a href="blog3.php" class="read-more-link">Opširnije</a>
                </div>
            </div>
        </div>
    </div>
</div>








<?php
        include "1footer.php";
?>
