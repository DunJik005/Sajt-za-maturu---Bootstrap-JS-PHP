<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic kontakt</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <div class="header">
        <img class="img-fluid studio" src="slike/headerkontakt.jpg">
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
                if (dodaj.innerText === 'Kontakt') {
                    dodaj.classList.add('active');
                }
            });
        });
    </script>








<div class="container-fluid contact-section dark">
    <div class="container dark">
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
        include 'dark2.php';
?>


<?php
        include "1footer.php";
?>
