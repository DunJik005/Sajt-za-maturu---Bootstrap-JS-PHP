<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic blog1</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <div class="header">
        <img class="img-fluid studio" src="slike/headerblog1.jpg">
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


<div class="container">
    <div class="row">
        <div class="col-md-6 text-center">
            <h1 class="heading">Kako da izgledate savršeno na svakoj fotografiji?</h1>
            <div class="row ispodnaslova">
                <div class="col-md-4 text-center">
                    <a href="blog3.php"><h3 class="subheading">Prethodni blog</h3></a>
                </div>
                <div class="col-md-4 text-center">
                    <p>Objavljeno: 1. juna 2023. godine</p>
                </div>
                <div class="col-md-4 text-center">
                    <a href="blog2.php"><h3 class="subheading">Sledeci blog</h3></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <img class="img-fluid rounded" src="slike/blog1.jpg">
        </div>
    </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="blog-intro">Danas je fotografija postala sastavni deo našeg svakodnevnog života. Svi želimo da izgledamo dobro na fotografijama koje delimo na društvenim mrežama ili čuvamo kao uspomene. Međutim, nekada nam se čini da nikada ne izgledamo savršeno na svakoj fotografiji. U ovom članku ćemo vam pružiti nekoliko korisnih saveta kako da izgledate savršeno na svakoj fotografiji.</p>
                <h3 class="subheading">1. Pripremite se unapred</h3>
                <p class="levo">Pre nego što se fotografišete, važno je da se pripremite unapred. Pazite na svoj izgled, obucite se prema prilici i odaberite garderobu koja vam najbolje pristaje. Takođe, pobrinite se da vaša koža bude hidrirana i negovana kako bi izgledala sjajno na fotografijama.</p>
                <h3 class="subheading">2. Pronađite svoj ugao</h3>
                <p class="levo">Svako lice ima svoj ugao koji najbolje ističe njegove karakteristike. Isprobajte različite uglove dok se fotografišete i pronađite onaj koji vam najviše odgovara. Nekada će to biti lagano naginjanje glave ili okretanje tela u određenom položaju. Kada pronađete svoj ugao, bićete samouvereniji na fotografijama.</p>
                <h3 class="subheading">3. Izbegavajte direktan pogled u kameru</h3>
                <p class="levo">Direktan pogled u kameru može delovati napadno na fotografijama. Umesto toga, pokušajte da usmerite pogled blago sa strane ili da fokusirate pogled negde izvan kadra. Ova tehnika može dodati misteriju i privlačnost vašim fotografijama.</p>
                <h3 class="subheading">4. Igrajte se sa svetlom</h3>
                <p class="levo">Svetlo je ključni faktor za dobre fotografije. Igrajte se sa svetlom tako da vam lice bude dobro osvetljeno i istaknuto. Izaberite prirodno svetlo ako je moguće i izbegavajte prejaku direktnu sunčevu svetlost koja može stvarati senke na licu. Takođe, možetekoristiti reflektor ili mekano osvetljenje da biste postigli glatki i ujednačeni izgled.</p>
                <h3 class="subheading">5. Neka vaš osmeh bude prirodan</h3>
                <p class="levo">Osmehe na fotografijama često može izgledati veštački i napadno. Pokušajte da održite prirodan osmeh tako što ćete se opustiti i pomisliti na nešto lepo ili smešno. Takođe, vodite računa o položaju vaših usana i zuba kako biste postigli lep osmeh.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 text-center">
                <a href="blog3.php"><h3 class="subheading">Prethodni blog</h3></a>
            </div>
            <div class="col-md-4 text-center">
                <p>Objavljeno: 1. juna 2023. godine</p>
            </div>
            <div class="col-md-4 text-center">
                <a href="blog2.php"><h3 class="subheading">Sledeci blog</h3></a>
            </div>
        </div>
</div>





<?php
        include "ytlogin.php";
?>



<?php
        include "1footer.php";
?>