<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <!-- karusel početne stranice -->
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2500">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="slike/studio.png" class="d-block w-100" alt="Slide 1">
            </div>
            <div class="carousel-item">
                
                <img src="slike/homepage2.jpg" class="d-block w-100" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="slike/homepage4.jpg" class="d-block w-100" alt="Slide 3">
            </div>
            <div class="carousel-item">
                <img src="slike/homepage3.jpg" class="d-block w-100" alt="Slide 3">
            </div>
        </div>
        <ul class="carousel-indicators">
            <li data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#headerCarousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#headerCarousel" data-bs-slide-to="2"></li>
            <li data-bs-target="#headerCarousel" data-bs-slide-to="3"></li>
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
                if (dodaj.innerText === 'Početna') {
                    dodaj.classList.add('active');
                }
            });
        });
    </script>








<!-- lepota, php kodic za proveru skrina u phpu i izbacivanje kursor animacije za male ekrane -->
<?php
    function isMobileDevice() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];
        $mobileDevices = array(
            'Android', 'webOS', 'iPhone', 'iPad',
            'iPod', 'BlackBerry', 'Windows Phone'
        );
    

        foreach ($mobileDevices as $device) {
            if (strpos($userAgent, $device) !== false) {
                return true;
            }
        }
    

        if (isset($_COOKIE['screen_width']) && $_COOKIE['screen_width'] <= 576) {
            return true;
        }
    
        return false;
    }
?>

<?php
    if (!isMobileDevice()) {
        include 'kursor.php';
    }
?>


<?php 
    include "dark2.php";
?>





<div class="container-fluid about-section dark">
    <div class="row">
        <div class="col-md-6">
            <div class="swap-pic">
            <img src="slike/onama.jpg" alt="O nama slika" class="img-fluid normal-img">
            <img src="slike/transparent.jpg" alt="Transparentna slika" class="img-fluid transparent-img">
            </div>
        </div>
        <div class="col-md-6 levo">
            <h2 class="heading">O nama</h2>
            <p class="blog-intro">
                Dobrodošli u Foto Studio Dun Jic - Vašeg pouzdanog partnera za uspomene koje traju večno! Sa dugogodišnjim iskustvom i strašću prema fotografiji, posvećeni smo pružanju vrhunskih usluga i proizvoda koji će obogatiti vaše posebne trenutke.
            </p>
            <p class="blog-intro">
                Naša misija je zabeležiti vaše najvažnije životne trenutke kroz visokokvalitetne fotografije i personalizovane proizvode. Bez obzira da li je u pitanju venčanje, porodično okupljanje ili posebna prilika, tu smo da stvorimo nezaboravne uspomene...
            </p>
        </div>
    </div>
</div>










    <div class="container-fluid services-section dark">
        <div class="container">
            <div class="row col-md-12 text-center">
                <h1 class="heading">
                    Usluge i dodatne informacije
                </h1>
            </div>
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="service-item dark">
                        <a href="usluga1_1.php">
                    <h3 class="dark">
                        Izrada foto puzzli
                    </h3>
                    <img src="slike/puzla.jpg">
                    </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-item dark">
                        <a href="usluga1_2.php">
                    <h3 class="dark">
                        Izrada kalendara
                    </h3>
                    <img src="slike/kalendar.jpg">
                    </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="service-item dark">
                        <a href="usluga1_3.php">
                    <h3 class="dark">
                        Foto na solji
                    </h3>
                    <img src="slike/solja.jpg">
                    </a>
                    </div>
                </div>
            </div>

            <div class="row text-center">
                <div class="col-md-4">
                <div class="service-item dark">
                    <a href="usluga2.php">
                <h3 class="dark">
                    Venčanje
                </h3>
                <img src="slike/vencanje.jpg">
                </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-item dark">
                    <a href="galerija.php">
                <h3 class="dark">
                    Foto galerija
                </h3>
                <img src="slike/fotogalerija.jpg">
                </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-item dark">
                    <a href="partneri.php">
                <h3 class="dark">
                    Partneri
                </h3>
                <img src="slike/partner.png">
                </a>
                </div>
            </div>
            </div>
        </div>
    </div>









<div class="container-fluid testimonial-section">
    <div class="container">
        <div class="row col-md-12 text-center vlk">
            <h3 class="italic">
                Šta kažu naši klijenti?
            </h3>
        </div>
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="testimonial-item">
                                <div class="klijent">
                                    <img src="slike/wwwww.png" class="klijentslika">
                                    <h4>Jake egzibicije</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <p class="preporuka">
                                Ne mogu se ispravim 'leba ti j****, treći espreso po redu. Sat ipo se budim, jaka krivina brate mili... Jaka krivina, i jak doručak, bekon ili ti ga slaninica od Mike Kobre, i jaja sa biber, kurkumu. Uf što jak sajt, jake egzibicije.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="testimonial-item">
                                <div class="klijent">
                                    <img src="slike/rikardo.jpg" class="klijentslika">
                                    <h4>Desingerica</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <p class="preporuka">
                            Dal ti tata shvata? (Šta?) Pet je konja plata - Vila sa bazenom, keš, četri advokata - Kabrio pred vrata, čuka puna zlata - Jedan espresso isključivo iz aparata - Moi ce soir je veux que toi à deux cent dans la gova - Bebo, kupim te u dva, moj si milion - Pour le shopping à Paris, dépense comme les Qatari - Bebo zlato, dolar, nek gori Lion.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                <div class="row">
                        <div class="col-md-4">
                            <div class="testimonial-item">
                                <div class="klijent">
                                    <img src="slike/miroljub.jpg" class="klijentslika">
                                    <h4>Miroljub Petrovic</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <p class="preporuka">
                            Imaš sve diplome i poređaš ih po zidu, uramiš, tako da mamica kad joj dođe komšinica na kafu kaže "Vidiš kako je moj sin pametan i uspešan, završio 17 škola i sad se zaposlio, radi u Glovu, prevozi pice po Mostaru". POD MAČ BATO!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev blabla" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next blabla" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>




    


<div class="container-fluid latest-blog-section dark">
    <div class="container">
        <div class="row col-md-12 text-center">
            <h3 class="heading">
                Najnovije u blogu
            </h3>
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







<div class="container-fluid partner-section dark">
    <h1 class="heading" style="text-align: center;">
        Naši partneri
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
<!--
<script>
    var kopija = document.querySelector(".partners").cloneNode(true);
    document.querySelector(".partner-section").appendChild(kopija);
</script>
-->








<div class="container-fluid contact-section dark">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <form id="contactForm">
                    <label for="name">Ime:</label>
                    <input type="text" id="name" name="name" placeholder="Ime..." required>

                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" placeholder="E-mail..." required>

                    <label for="phone">Telefon:</label>
                    <input type="tel" id="phone" name="phone" placeholder="Telefon..." required>

                    <label for="message">Poruka:</label>
                    <textarea id="message" name="message" placeholder="Poruka..." rows="4" required></textarea>
                    <button type="submit">Pošalji poruku</button>
                </form>
            </div>
            <div class="col-md-6">
                <h3>Pišite nam</h3>
                <p>Pitanja vezana za fotografiju, opremu, termine
                    i sve ostalo što vas interesuje…</p>
                <p>Kloka BB, 34313 Natalinci<br>Srbija</p>
                <p>aca.dunjic111@gmail.com</p>
                <p><b>+381 65 32 55 952</b></p>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d119673.67464683902!2d20.746662188352786!3d44.28624435920828!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4750cb3bac760797%3A0x5516e5f44abe7eb8!2z0JrQu9C-0LrQsA!5e0!3m2!1ssr!2srs!4v1702055776835!5m2!1ssr!2srs" width="500" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener("DOMContentLoaded", function () {
        var form = document.getElementById("contactForm");
        
        form.addEventListener("submit", function (event) {
            event.preventDefault(); // Prevent default form submission
            
            // Ovde možete dodati dodatnu logiku, kao što je slanje podataka na server
            
            alert("Poruka je uspešno poslata!"); // Prikaz alert poruke
            
            // Očisti formu
            form.reset();
        });
    });
</script>










                <?php
                include 'ytlogin.php'
                ?>


            <?php include 'kalendar/calendar.php'; ?>


                
    <?php
        include "1footer.php";
?>