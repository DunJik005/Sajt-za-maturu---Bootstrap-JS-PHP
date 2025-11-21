<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic usluga3</title>
    <link href="css.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="kod.js"></script>
</head>
<body class="dark">
    <div class="header">
        <img class="img-fluid studio" src="slike/headermug.jpg">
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
        include "ytlogin.php";
?>





<div style="margin-bottom: 50px;" class="container">
    <div class="row">
        <div class="col-md-6 text-center">
            <h1 class="heading">Foto Šolja - Savršen poklon</h1>
            <div class="row ispodnaslova">
                <div class="col-md-4 text-center">
                    <a href="usluga1_1.php"><h3 class="subheading">Foto puzzle</h3></a>
                </div>
                <div class="col-md-4 text-center">
                </div>
                <div class="col-md-4 text-center">
                    <a href="usluga1_2.php"><h3 class="subheading">Izrada kalendara</h3></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <img class="img-fluid rounded" src="slike/fotosolja.jpg">
        </div>
    </div>
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="blog-intro">Specijalno dizajnirana foto šolja može biti odličan poklon za razne prilike: rođendan, novu godinu, dan zaljubljenih kao i ostale važne događaje u životu. A možda i bez povoda? Život čine male stvari a specijalno dizajnirana šolja, samo za dragu osobu, izmamiće joj osmeh na lice. Uz magičnu foto šolju svako jutro može da Vam počinje uz sliku najdraže osobe ili neku omiljenu fotografiju dok pijete čaj ili kafu! Foto šolje su i idealan poklon ako želite da budete originalni, drugačiji ili jednostavno želite da obradujete dragu osobu ili sebe, zašto da ne?</p>
                </div>
                <form id="contactForm">
                    <label class="borderform">Vrsta:</label>
                    <div>
                        <input type="radio" id="small" name="shapeSize" value="10" required>
                        <label class="formalevo" for="small">Foto šolja 3dcl bela ~ 10€</label>
                    </div>
                
                    <div>
                        <input type="radio" id="medium" name="shapeSize" value="15">
                        <label class="formalevo" for="medium">Magična foto šolja 3dcl crna ~ 15€</label>
                    </div>

                    <div>
                        <input type="radio" id="large" name="shapeSize" value="25">
                        <label class="formalevo" for="large">Set 6 šoljica za kafu ~ 25€</label>
                    </div>
                
                    <label for="name">Ime:</label>
                    <input type="text" id="name" name="name" placeholder="Ime..." required>

                    <label for="text">Mejl:</label>
                    <input type="text" id="email" name="email" placeholder="Mejl..." required>

                    <label for="phone">Telefon:</label>
                    <input type="tel" id="phone" name="phone" placeholder="Telefon..." required>

                    <label for="photo">Izaberi sliku:</label>
                    <input type="file" id="photo" name="photo" accept="image/*" required>

                    <label for="message">Dodatne informacije:</label>
                    <textarea id="message" name="message" placeholder="Dodatne informacije..." rows="4"></textarea>
                    <button type="submit">Poruči foto šolju</button>
                </form>
        </div>
</div>







<?php
        include "1footer.php";
?>



























<script src="https://unpkg.com/@supabase/supabase-js@2"></script> 
<script>

document.getElementById('contactForm').addEventListener('submit', async function(event) {
    event.preventDefault(); // Prevent the form from submitting normally
    console.log("Form submitted!");
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const phone = document.getElementById('phone').value;
    const photo = document.getElementById('photo').files[0];
    const cena = document.querySelector('input[name="shapeSize"]:checked').value;

    try {
            const { data: photoData, error: photoError } = await _supabase
                .storage
                .from('studio')
                .upload(`/${photo.name}`, photo);

        if (photoError) {
            throw photoError;
        }

        console.log('Photo uploaded successfully:', photoData);
      //  console.log(photoData.Key);




      const { data: photoUrlData, error: photoUrlError } = await _supabase
            .storage
            .from('studio')
            .getPublicUrl(`${photo.name}`);

        if (photoUrlError) {
            throw photoUrlError;
        }

        const photoURL = photoUrlData.publicUrl;
       // const photoURL = photoUrlData;
        console.log(photoURL);





        // Fetch username based on email
        const { data: userData, error: userError } = await _supabase
            .from('Users')
            .select('username')
            .eq('email', email)
            .single();


        if (userError) {
            throw userError;
        }

        if (!userData) {
            throw new Error('User not found with the provided email');
        }

        const username = userData.username;
       // const photoURL = `https://supabase.com/dashboard/project/kvxswebzyfogzgiclagy/storage/buckets/studio/${photo.name}`;


        const { data, error } = await _supabase
            .from('puzzle')
            .insert([
                {
                    username: username,
                    email: email,
                    telefon: phone,
                    cena: cena,
                    image_url: photoURL, //signedUrl
                    sorta: "Šolja"
                }
            ]);

            console.log(photoURL);

        if (error) {
            throw error;
        }

        console.log('Puzzle added successfully:', data);
        alert('Puzzle added successfully!');
    } catch (error) {
        console.error('Error adding puzzle:', error.message);
        alert('Error adding puzzle. Please try again.');
    }
});

</script>