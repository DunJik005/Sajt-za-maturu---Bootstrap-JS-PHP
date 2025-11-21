<link href="ytlogin.css" rel="stylesheet">







<div class="wrapper">
    <span class="icon-close">
        <ion-icon name="close"></ion-icon>
    </span>



    <div class="form-box login">
        <h2>Login</h2>
        <form id="loginForm">
            <div class="input-box">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" id="lmail" required>
                <label>Email</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                <input type="password" id="lpass" required>
                <label>Password</label>
            </div>
            <div class="remember-forget">
                <label>
                    <input type="checkbox">Remember me
                </label>
            </div>
            <button type="submit" class="btn">Login</button>
            <div class="login-register">
                <p> Dont have account ? <a href="#" class="register-link"> Register</a></p>
            </div>
        </form>
    </div>




    <div class="form-box register">
        <h2>Registration</h2>
        <form id="registerForm">
        <div class="input-box">
                <span class="icon"><ion-icon name="person"></ion-icon></span>
                <input type="text" id="rname" required>
                <label>Username</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" id="rmail" required>
                <label>Email</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                <input type="password" id="rpass" required>
                <label>Password</label>
            </div>
            <div class="remember-forget">
                <label>
                    <input type="checkbox" required>I agree to terms and conditions
                </label>
            </div>
            <button type="submit" class="btn" id="registerbtn">Register</button>
            <div class="login-register">
                <p> Already have an account ? <a href="#" class="login-link"> Login</a></p>
            </div>
        </form>
    </div>










<!-- logout forma kodic html i ispod je javascript  -->
        <div class="form-box logout">
            <h2>Dobro došao na naš skroman sajt, <span id="username"></span></h2>
            <button type="button" class="btn" id="logoutBtn">Logout</button>
            <button type="button" class="btn" id="adminBtn">Admin Panel</button>
        </div>


</div>






<script src="https://unpkg.com/@supabase/supabase-js@2"></script> 
<script>
            const adminBtn = document.getElementById('adminBtn');
            const usernameSpan = document.getElementById('username');


            adminBtn.addEventListener('click', () => {
                window.location.href = 'admin.php';
            });


    const url = 'https://csdchlsyldefzhtphbof.supabase.co';
    const key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImNzZGNobHN5bGRlZnpodHBoYm9mIiwicm9sZSI6ImFub24iLCJpYXQiOjE3Mjk5NjM1ODMsImV4cCI6MjA0NTUzOTU4M30.I8TydypuvWG2nNBavFt2RXw-mtwzjePA-YmgDMzIAKM';
    const _supabase = supabase.createClient(url, key);



    document.getElementById('registerForm').addEventListener('submit', submitForm);
    document.getElementById('loginForm').addEventListener('submit', submitLoginForm);



    async function submitForm(event) {
    event.preventDefault();

    let rname = event.target['rname'].value;
    let rmail = event.target['rmail'].value;
    let rpass = event.target['rpass'].value;

    try {
        /*
        // Provjera postoji li već registrirani korisnik koji je prijavljen
        const { data: loggedInUsers, error: loggedInUsersError } = await _supabase
            .from('Users')
            .select('id')
            .eq('login', true);

        if (loggedInUsersError) {
            throw loggedInUsersError;
        }

        if (loggedInUsers.length > 0) {
            // Ako postoji registrirani korisnik koji je prijavljen, prikaži poruku i prekini proces registracije
            alert('A user is already registered. Please log in first.');
            return;
        }
        */

        // Ako nema prijavljenih korisnika, registriraj novog korisnika
        const { data, error } = await _supabase
            .from("Users")
            .insert([{ username: rname,
                        email: rmail,
                        password: rpass,
                        login: true }]);
                    

        if (error) {
            throw error;
        }


        saveLoggedInUserToLocalStorage({ username: rname, email: rmail, password: rpass, login: true });
        console.log('User registered successfully:', data);
        alert('Registration successful!');





        //i ovo mora da se radi preko storage-a
        //kod za menjaje iz register u logout direktno posle submita
        usernameElement.textContent = rname;
        usernameSpan.textContent = rname;
        wrapper.classList.remove('active');
        wrapper.classList.remove('deactive');
        wrapper.classList.add('logoff');

        // Provera za admin button
        if (usernameSpan.textContent !== "123") {
            adminBtn.disabled = true;
        }







    } catch (error) {
        console.error('Error registering user:', error);
        alert('Error registering user. Please try again.');
    }
}

    



    
    async function submitLoginForm(event) {
    event.preventDefault();

    let lmail = event.target['lmail'].value;
    let lpass = event.target['lpass'].value;

    try {
        const { data: korisnik, error: greska } = await _supabase
            .from('Users')
            .select('*')
            .eq('email', lmail);

            if (greska) {
                throw greska;
            }

            if (korisnik.length === 0) {
                // Ako korisnik sa datim emailom ne postoji, prikaži odgovarajuću poruku
                alert('Korisnik sa datim emailom ne postoji.');
                return;
            }

        // Ako korisnik sa datim emailom postoji, proveri da li je šifra tačna
        const korisnikSaEmailom = korisnik[0];
            if (korisnikSaEmailom.password !== lpass) {
                // Ako šifra nije tačna, prikaži odgovarajuću poruku
                alert('Pogrešna šifra.');
                return;
            }

        // Ako je sve u redu, označi korisnika kao prijavljenog
        const { data, error } = await _supabase
            .from('Users')
            .update({ login: true })
            .eq('email', lmail);

            if (error) {
                throw error;
            }


            console.log('User logged in successfully:', data);
            alert('Login successful!');
            saveLoggedInUserToLocalStorage(korisnikSaEmailom);


        //kod za menjaje iz login u logout direktno posle submita
        const loggedInUser = getLoggedInUserFromLocalStorage();

        if (loggedInUser) {
            const username = loggedInUser.username;
            usernameElement.textContent = username;
            usernameSpan.textContent = username;
        }

        console.log(usernameSpan.textContent);

        wrapper.classList.remove('active');
        wrapper.classList.remove('deactive');
        wrapper.classList.add('logoff');

        // Provera za admin button
        if (usernameSpan.textContent !== "123") {
            adminBtn.disabled = true;
        } else {
            adminBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error signing in user:', error.message);
        alert('Error signing in user. Please try again.');
    }
}








    // Dodajte ovo iznad ostatka JavaScript koda
// Dodajte ovo iznad ostatka JavaScript koda
const wrapper = document.querySelector('.wrapper');
const loginForm = document.querySelector('.form-box.login');
const registerForm = document.querySelector('.form-box.register');
const logoutForm = document.querySelector('.form-box.logout');
const usernameElement = document.getElementById('username');




// Provera je li korisnik već prijavljen prilikom učitavanja stranice
 window.addEventListener('DOMContentLoaded', async () => {
   /* 
        const { data: loggedInUser, error } = await _supabase
            .from('Users')
            .select('username')
            .eq('login', true);

        if (error) {
            throw error;
        }
*/
    const loggedInUser = getLoggedInUserFromLocalStorage();

        if (loggedInUser/* .length > 0 */) {
            // Ako je korisnik prijavljen, prikaži form-box logout i postavi korisničko ime
            usernameElement.textContent = loggedInUser/*[0]*/.username;
            wrapper.classList.add('logoff'); // Dodaj klasu logoff wrapper-u
        } else {
            // Ako korisnik nije prijavljen, ukloni klasu logoff sa wrapper-a
            wrapper.classList.remove('logoff');
            wrapper.classList.add('active');
        }
    
});




// i ovde da ne menja sve trueove u falsove
// Dodajte ovaj event listener za logout dugme
const logoutBtn = document.getElementById('logoutBtn');
logoutBtn.addEventListener('click', async () => {
   const loggedInUser = getLoggedInUserFromLocalStorage().username;

    try {
        const { data, error } = await _supabase
            .from('Users')
            .update({ login: false })
            .eq('username', loggedInUser);
            

        if (error) {
            throw error;
        }
        localStorage.removeItem('loggedInUser');
        // Sakrij form-box logout nakon odjave
        wrapper.classList.remove('logoff');
        wrapper.classList.add('active');

        console.log('User logged out successfully:', data);
    } catch (error) {
        console.error('Error logging out user:', error.message);
    }

    if (window.location.pathname.includes("admin.php") && usernameSpan.textContent === "123") {
            // Ako je korisničko ime "123", preusmeri korisnika na home.php
            window.location.href = 'home.php';
    }
});


</script>










<div class="korpa">
    <ion-icon name="person-circle" id="korpa"></ion-icon>
</div>











<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script>

    const loginLink = document.querySelector('.login-link');
    const registerLink = document.querySelector('.register-link');
    const btnPopPup = document.querySelector('#korpa');
    const iconClose = document.querySelector('.icon-close');
    




    // klik na coveculjka za otvaranje forme
btnPopPup.addEventListener('click', () => {
    wrapper.classList.add('active-popup');

    // Provera je li korisnik već prijavljen
    const loggedInUser = getLoggedInUserFromLocalStorage();

    if (loggedInUser) {
        // Ako je korisnik prijavljen, prikaži form-box logout i postavi korisničko ime
        usernameElement.textContent = loggedInUser.username;
        usernameSpan.textContent = loggedInUser.username;
        wrapper.classList.remove('active');
        wrapper.classList.remove('deactive');
        wrapper.classList.add('logoff'); // Dodaj klasu logoff wrapper-u

        // Provera za admin panel
        if (loggedInUser.username !== "123") {
            adminBtn.disabled = true; // Onemogućavanje dugmeta ako username nije "123"
        } else {
            adminBtn.disabled = false; // Omogućavanje dugmeta ako username jeste "123"
        }
    } else {
        // Ako korisnik nije prijavljen, ukloni klasu logoff sa wrapper-a
        wrapper.classList.remove('logoff');
        wrapper.classList.add('active');

        // Resetujemo tekst korisničkog imena
        usernameElement.textContent = '';
        usernameSpan.textContent = '';

        // Onemogući admin dugme ako korisnik nije prijavljen
        adminBtn.disabled = true;
    }
});














        function saveLoggedInUserToLocalStorage(user) {
             localStorage.setItem('loggedInUser', JSON.stringify(user));
        }



        // Funkcija za dobijanje informacija o trenutno prijavljenom korisniku iz lokalnog skladišta
        function getLoggedInUserFromLocalStorage() {
            const user = localStorage.getItem('loggedInUser');
            return user ? JSON.parse(user) : null;
        }




// provera za hakere
        window.addEventListener('DOMContentLoaded', () => {
    const loggedInUser = getLoggedInUserFromLocalStorage();
    const currentAdminPage = window.location.pathname;
    const allowedAdminPages = ["/sajtic/admin.php", "/sajtic/admin1.php", "/sajtic/admin2.php", "/sajtic/admin3.php", "/sajtic/admin4.php", "/sajtic/admin5.php", "/sajtic/admin6.php"];

    console.log("loggedInUser:", loggedInUser);
    console.log("currentAdminPage:", currentAdminPage);
    console.log("allowedAdminPages:", allowedAdminPages);

    if ((allowedAdminPages.includes(currentAdminPage) && loggedInUser && loggedInUser.username !== "123") || (!loggedInUser && allowedAdminPages.includes(currentAdminPage))) {
        console.log("Access denied.");
        alert("Hakerima zabranjen pristup, pokušaj ponovo da se loguješ!");
        window.location.href = 'home.php';
    }
});






    registerLink.addEventListener('click', () => {
        event.preventDefault();
        wrapper.classList.add('active');
        wrapper.classList.remove('deactive');
    });

    loginLink.addEventListener('click', () => {
        event.preventDefault();
        wrapper.classList.remove('active');
        wrapper.classList.add('deactive');
    });


    btnPopPup.addEventListener('click', () => {
        wrapper.classList.add('active-popup');
    });

    iconClose.addEventListener('click', () => {
        wrapper.classList.remove('active-popup');
       // wrapper.classList.remove('active');
        wrapper.classList.remove('deactive');
    });
</script>




