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
    <link href="lightbox.css" rel="stylesheet">
</head>
<body class="dark">

    <div class="header">
        <img class="img-fluid studio" src="slike/headerpuzzle.jpg">
    </div>



<?php 
        include '1navbar.php';
?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var aktivan = document.querySelectorAll('.navbar-nav .nav-link');
        aktivan.forEach(function(dodaj) {
            if (dodaj.innerText.trim() === 'Galerija') {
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
<?php
        include 'ytlogin.php';
?>











<div class="container text-center">
    <h1 class="heading">
        Njene slike sad u mojoj galeriji
    </h1>
<div class="container g1">
    <div class="gallery">
        <a href="slike/galerija1.jpg" data-lightbox="models" data-title="Caption1">
            <img src="slike/galerija1.jpg">
        </a>
        <a href="slike/galerija2.jpg" data-lightbox="models" data-title="Caption2">
            <img src="slike/galerija2.jpg">
        </a>
        <a href="slike/galerija3.jpg" data-lightbox="models" data-title="Caption3">
            <img src="slike/galerija3.jpg">
        </a>
        <a href="slike/galerija4.jpg" data-lightbox="models" data-title="Caption4">
            <img src="slike/galerija4.jpg">
        </a>
        <a href="slike/galerija5.jpg" data-lightbox="models" data-title="Caption5">
            <img src="slike/galerija5.jpg">
        </a>
        <a href="slike/galerija6.jpg" data-lightbox="models" data-title="Caption6">
            <img src="slike/galerija6.jpg">
        </a>
        <a href="slike/galerija7.jpg" data-lightbox="models" data-title="Caption7">
            <img src="slike/galerija7.jpg">
        </a>
        <a href="slike/galerija8.jpg" data-lightbox="models" data-title="Caption8">
            <img src="slike/galerija8.jpg">
        </a>
        <a href="slike/galerija9.jpg" data-lightbox="models" data-title="Caption9">
            <img src="slike/galerija9.jpg">
        </a>
    </div>
</div>
</div>








<script src="lightbox-plus-jquery.js"></script>
<?php
        include '1footer.php';
?>