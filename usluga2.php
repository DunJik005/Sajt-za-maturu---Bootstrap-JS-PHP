<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic vencanje</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
        <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="slike/slide1.jpg" class="d-block w-100" alt="Slide 1">
                    <div class="carousel-text">
                        <h3>Zapamtite čarolije Vašeg venčanja...</h3>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="slike/slide2.jpg" class="d-block w-100" alt="Slide 2">
                    <div class="carousel-text">
                        <h3>Gde svaki trenutak postaje večna uspomena...</h3>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="slike/slide3.jpg" class="d-block w-100" alt="Slide 3">
                    <div class="carousel-text">
                        <h3>Uz Dun Jic Foto Studio...</h3>
                    </div>
                </div>
            </div>
        <ul class="carousel-indicators">
            <li data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#headerCarousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#headerCarousel" data-bs-slide-to="2"></li>
        </ul>
            <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    





    <?php
        include "1navbar.php";
?>


<script>
        document.addEventListener("DOMContentLoaded", function() {
            var aktivan = document.querySelectorAll('.navbar-nav .nav-link');
            aktivan.forEach(function(dodaj) {
                if (dodaj.innerText.trim() === 'Usluge') {
                    dodaj.classList.add('active');
                }
            });
        });
    </script>





<?php
        include 'dark2.php';
?>
<?php
        include 'kursor.php';
?>

       <!--
<script>
    // kod gde ne includuje kursor.php ako je screen manji od 576px
    window.addEventListener('resize', function(e) {
        let screenWidth = window.screen.width;
        // You can adjust the condition based on your requirement
        if (screenWidth > 768) {
            // Send AJAX request to include PHP file
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    // Code returned from PHP file
                    console.log(this.responseText);
                }
            };
            xhttp.open("GET", "kursor.php", true);
            xhttp.send();
        }
    });
</script>
-->









<div class="container">
        <div class="text-center">
    <h1 class="heading" style="margin-bottom: 30px">Naše Usluge</h1>
        </div>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <img src="slike/service1.jpg" class="card-img-top" alt="Fotografisanje vencanja">
                <div class="card-body dark">
                    <h5 class="card-title">Fotografisanje venčanja</h5>
                    <p class="card-text">Uz našu uslugu fotografisanja venčanja, zabeležićemo svaki poseban trenutak vašeg velikog dana. Naši iskusni fotografi uhvatiće svaki osmeh, svaki pogled zaljubljenih, i stvoriti nezaboravne vizualne uspomene koje će trajati zauvek. Sa pažljivim pristupom i kreativnim okom, obezbedićemo da svaki dragoceni trenutak bude zabeležen na jedinstven i umetnički način.</p>
                    <ul class="service-options">
                        <li id="option1_1"><b>50€</b> ∼ 100+ fotografija i 10% Lightroom obrada</li>
                        <li id="option1_2"><b>100€</b> ∼ 250+ fotografija i 15% Lightroom obrada</li>
                        <li id="option1_3"><b>150€</b> ∼ 400+ fotografija, Mladenački ram i 25% Lightroom obrada</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="slike/service2.jpg" class="card-img-top" alt="Fotografisanje vencanja">
                <div class="card-body dark">
                    <h5 class="card-title">Snimanje venčanja</h5>
                    <p class="card-text">Naša usluga snimanja venčanja donosi dinamičan pristup dokumentovanju vašeg posebnog dana. Profesionalni kamermani će uhvatiti svaki trenutak, kreirajući emotivan video zapis koji će vam omogućiti da ponovo doživite vaše venčanje. Sa pažljivim uređivanjem i odabirom muzike, obezbedićemo da svaki kadar oživi, čineći vašu priču posebnom i jedinstvenom.</p>
                    <ul class="service-options">
                        <li id="option2_1"><b>70€</b> ∼ 2h snimka u 4K rezoluciji</li>
                        <li id="option2_2"><b>100€</b> ∼ 3h snimka i Trailer u 4K rezoluciji</li>
                        <li id="option2_3"><b>150€</b> ∼ 4h snimka, Trailer i snimanje 360° u 4K u rezoluciji</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <img src="slike/service3.jpg" class="card-img-top" alt="Fotografisanje vencanja">
                <div class="card-body dark">
                    <h5 class="card-title">Snimanje dronom</h5>
                    <p class="card-text">Zaista podignite svoje venčanje na novi nivo uz našu uslugu snimanja dronom. Ovaj inovativni pristup omogućava nam da uhvatimo spektakularne snimke iz vazduha, pružajući vam nezaboravan pogled na vašu ceremoniju i proslavu. Dron snimanje dodaje dimenziju i eleganciju, stvarajući nezaboravne vizuelne prikaze koji će ostati urezani u sećanje kao jedinstvena uspomena na vaš poseban i neponovljiv dan.</p>
                    <ul class="service-options">
                        <li id="option3_1"><b>150€</b> ∼ 2h prisustva drona</li>
                        <li id="option3_2"><b>200€</b> ∼ 4h prisustva drona</li>
                        <li id="option3_3"><b>250€</b> ∼ Celodnevno prisustvo drona</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>







<?php
        include "ytlogin.php";
?>


<?php 
        include "kalendar/calendar.php"
?>


<?php
        include "1footer.php";
?>