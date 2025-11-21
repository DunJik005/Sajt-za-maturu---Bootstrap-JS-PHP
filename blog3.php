<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic blog3</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <div class="header">
        <img class="img-fluid studio" src="slike/headerblog3.jpg">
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




<div class="container">
    <div class="row">
        <div class="col-md-6 text-center">
            <h1 class="heading">Veština Fotografisanja Venčanja - Kako zabeležiti ljubav?</h1>
            <div class="row ispodnaslova">
                <div class="col-md-4 text-center">
                    <a href="blog2.php"><h3 class="subheading">Prethodni blog</h3></a>
                </div>
                <div class="col-md-4 text-center">
                    <p>Objavljeno: 14. februara 2023. godine</p>
                </div>
                <div class="col-md-4 text-center">
                    <a href="blog1.php"><h3 class="subheading">Sledeci blog</h3></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <img class="img-fluid rounded" src="slike/blog3.jpg">
        </div>
    </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="blog-intro">Priprema za profesionalno fotografisanje venčanja zahteva više od tehničkog znanja o kamerama i osvetljenju. To je umetnost koja zahteva osetljivost prema trenucima punim emocija, sposobnost da uhvatite ljubav i radost u svakom kadru. Ako želite da unapredite svoju veštinu fotografisanja venčanja, ova oblast ima mnogo aspekata koje možete istražiti i usavršiti. U ovom članku, istražićemo ključne korake i tehnike koje vam mogu pomoći da postanete bolji fotograf venčanja.</p>
                <h3 class="subheading">1. Razumevanje Estetike Venčanja</h3>
                <p class="levo">Prvi korak ka uspešnom fotografisanju venčanja je duboko razumevanje estetike ovog posebnog događaja. Venčanja su često ispunjena detaljima poput cvetnih aranžmana, dekoracija i venčanice. Važno je da budete svesni ovih detalja kako biste ih uspešno uhvatili na fotografijama.</p>
                <h3 class="subheading">2. Upotreba Prirodnog Svetla</h3>
                <p class="levo">Prirodno svetlo može stvoriti magičnu atmosferu na fotografijama venčanja. Iskoristite svetlost iz prozora ili otvorenog prostora da istaknete lica mladenaca i gostiju. Izbegavajte prejaku direktnu sunčevu svetlost koja može stvarati oštre senke.</p>
                <h3 class="subheading">3. Portretisanje Emocija</h3>
                <p class="levo">Vaša uloga nije samo da fotografišete događaj, već i da zabeležite emocije i trenutke ljubavi. Usmerite se na spontane trenutke, kao što su osmesi, suze radosnice i nežni dodiri. Ove fotografije će dodati dubinu i emotivni aspekt vašem portfoliju.</p>
                <h3 class="subheading">4. Kreativna Perspektiva</h3>
                <p class="levo">Igrajte se sa različitim uglovima i perspektivama kako biste uneli kreativnost u vaše fotografije. Pokušajte sa visokim i niskim uglovima, kao i sa dijagonalnim kompozicijama.</p>
                <h3 class="subheading">5. Rad sa Parom</h3>
                <p class="levo">Udobnost para isijava na fotografijama. Razgovarajte sa mladencima pre događaja kako biste ih bolje upoznali. Ovo će vam pomoći da uhvatite njihove prirodne izraze i trenutke intimnosti.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 text-center">
                <a href="blog2.php"><h3 class="subheading">Prethodni blog</h3></a>
            </div>
            <div class="col-md-4 text-center">
                <p>Objavljeno: 14. februara 2023. godine</p>
            </div>
            <div class="col-md-4 text-center">
                <a href="blog1.php"><h3 class="subheading">Sledeci blog</h3></a>
            </div>
        </div>
</div>







<?php
        include "1footer.php";
?>
