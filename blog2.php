<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic blog2</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <div class="header">
        <img class="img-fluid studio" src="slike/headerblog2.jpg">
    </div>





    <?php
        include "1navbar.php";
?>
<?php
        include 'kursor.php';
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

<?php
        include "ytlogin.php";
?>

<div class="container">
    <div class="row">
        <div class="col-md-6 text-center">
            <h1 class="heading">Postprodukcija fotografija - Šta se dešava posle slikanja?</h1>
            <div class="row ispodnaslova">
                <div class="col-md-4 text-center">
                    <a href="blog1.php"><h3 class="subheading">Prethodni blog</h3></a>
                </div>
                <div class="col-md-4 text-center">
                    <p>Objavljeno: 17. marta 2023. godine</p>
                </div>
                <div class="col-md-4 text-center">
                    <a href="blog3.php"><h3 class="subheading">Sledeci blog</h3></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <img class="img-fluid rounded" src="slike/blog2.jpg">
        </div>
    </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="blog-intro">U današnje vreme, digitalna fotografija postala je jedna od najčešćih metoda beleženja trenutaka, događaja i sećanja. Kako bi se fotografije istakle, često se koristi proces postprodukcije. Ovaj proces uključuje različite tehnike obrade slike koje se primenjuju nakon što je fotografija snimljena. Postprodukcija fotografija nije samo proces koji dodaje estetski izgled vašim slikama, već takođe može da pomogne u popravljanju grešaka koje ste napravili tokom fotografisanja.</p>
                <h3 class="subheading">Šta je postprodukcija fotografija?</h3>
                <p class="levo">Postprodukcija fotografija je proces obrade slike nakon što je snimljena. Ovaj proces uključuje različite tehnike, kao što su podešavanje svetlosti i kontrasta, balansiranje boja, uklanjanje mrlja i neželjenih elemenata sa slike, kao i mnoge druge.</p>
                <h3 class="subheading">Zašto je postprodukcija fotografija važna?</h3>
                <p class="levo">Postprodukcija fotografija može da pomogne u poboljšanju kvaliteta slike i učini je atraktivnijom za publiku. Ova tehnika takođe može da pomogne u popravljanju grešaka koje su napravljene tokom snimanja.</p>
                <h3 class="subheading">Kako se radi postprodukcija fotografija?</h3>
                <p class="levo">Postprodukcija fotografija se može raditi ručno ili uz pomoć softvera za obradu slika. Softveri poput Adobe Photoshop-a, Lightroom-a i Capture One-a su popularni među profesionalnim fotografima jer nude širok spektar alata za postprodukciju fotografija.</p>
                <h3 class="subheading">Kako odabrati pravi softver za postprodukciju fotografija?</h3>
                <p class="levo">Odabir pravog softvera za postprodukciju fotografija može biti težak izbor. Međutim, softver koji izaberete treba da odgovara vašim potrebama i nivou znanja. Za početnike, Lightroom može biti dobar izbor jer nudi jednostavno sučelje i osnovne alate za postprodukciju fotografija. S druge strane, Photoshop i Capture One su moćni softveri koji nude napredne funkcije i alate za profesionalnu postprodukciju fotografija.</p>
                <h3 class="subheading">Kako se pripremiti za postprodukciju fotografija?</h3>
                <p class="levo">Pre nego što počnete sa postprodukcijom fotografija, važno je da pravilno pripremite svoju opremu. Uverite se da je vaša kamera kalibrisana i da ste snimili u RAW formatu. RAW format vam omogućava veću fleksibilnost u postprodukciji fotografija.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 text-center">
                <a href="blog1.php"><h3 class="subheading">Prethodni blog</h3></a>
            </div>
            <div class="col-md-4 text-center">
                <p>Objavljeno: 17. marta 2023. godine</p>
            </div>
            <div class="col-md-4 text-center">
                <a href="blog3.php"><h3 class="subheading">Sledeci blog</h3></a>
            </div>
        </div>
</div>







<?php
        include "1footer.php";
?>
