<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fotografski studio Dunjic</title>
    <link href="css.css" rel="stylesheet">
   <!-- <link href="admin.css" rel="stylesheet">  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/941d123c2d.js" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/@supabase/supabase-js@2"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body class="dark">
<?php include "1navbar.php"; ?>


<h1 class="heading" style="text-align: center; margin-top: 120px;">
        Tabela <strong>prihvaćenih termina</strong>
</h1>



<div class="table-responsive" style="margin-top: 50px;">
    <table id="calendar-table" class="table table-striped"></table>
</div>

<div class="container-fluid">
<div class="row" style="margin-bottom: 30px;">
        <div class="col-md-6">
            <!-- Druga dva hyperlinka -->
            <a href="admin2.php">
                <h3 class="subheading">Tabela <strong> odbijenih termina </strong></h3>
            </a>
        </div>
        <div class="col-md-6">
            <!-- Treći par hyperlinka -->
            <a href="admin3.php">
                <h3 class="subheading">Tabela <strong> termina na čekanju </strong> </h3>
            </a>
        </div>
</div>

<div class="row" style="margin-bottom: 30px;">
        <div class="col-md-4">
        <a href="admin.php">
                <h3 class="subheading">Admin panel</h3>
            </a>
        </div>
</div>
</div>


<script>
    async function loadCalendarTable() {
        const url = 'https://csdchlsyldefzhtphbof.supabase.co';
        const key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6ImNzZGNobHN5bGRlZnpodHBoYm9mIiwicm9sZSI6ImFub24iLCJpYXQiOjE3Mjk5NjM1ODMsImV4cCI6MjA0NTUzOTU4M30.I8TydypuvWG2nNBavFt2RXw-mtwzjePA-YmgDMzIAKM';
        const _supabase = supabase.createClient(url, key);





/*

        window.addEventListener('DOMContentLoaded', async () => {
    try {
        const { data: loggedInUser, error } = await _supabase
            .from('Users')
            .select('*')
            .eq('username', '123')
            .is('login', true);

        if (error) {
            throw error;
        }

        if (loggedInUser.length > 0) {
        } else {
            window.location.href = 'home.php';
            alert("Hakerima zabranjen pristup, pokusaj ponovo da se loginujes!");
        }
    } catch (error) {
        console.error('Error checking login status:', error.message);
    }
});


*/


        try {
            const { data: calendarData, error } = await _supabase
                .from('Calendar')
                .select('*')
                .eq('status', 'prihvacen')

            if (error) {
                throw error;
            }

            let tableHtml = '<table class="table table-striped"><thead><tr><th>Email</th><th>Telefon</th><th>Lokacija</th><th>Slike</th><th>Snimak</th><th>Dron</th><th>Vreme</th><th>Poslato</th><th>Status</th></tr></thead><tbody>';

            calendarData.forEach(entry => {
                tableHtml += '<tr>';
                tableHtml += `<td>${entry.email}</td>`;
                tableHtml += `<td>${entry.telefon}</td>`;
                tableHtml += `<td>${entry.lokacija}</td>`;
                tableHtml += `<td>${entry.slike}</td>`;
                tableHtml += `<td>${entry.snimak}</td>`;
                tableHtml += `<td>${entry.dron}</td>`;
                tableHtml += `<td>${entry.vreme}</td>`;
                tableHtml += `<td>${entry.created_at}</td>`;
                tableHtml += '<td>';
                tableHtml += `<select onchange="updateCalendarStatus(this, '${entry.id}')">`;
                if (entry.status === null) {
                    tableHtml += '<option value="" selected disabled hidden>Izaberite status</option>';
                }
                tableHtml += `<option value="prihvacen" ${entry.status === 'prihvacen' ? 'selected' : ''}>Prihvaćen</option>`;
                tableHtml += `<option value="odbijen" ${entry.status === 'odbijen' ? 'selected' : ''}>Odbijen</option>`;
                tableHtml += `</select>`;
                tableHtml += '</td>';
                tableHtml += '</tr>';
            });

            tableHtml += '</tbody></table>';

            document.getElementById('calendar-table').innerHTML = tableHtml;
        } catch (error) {
            console.error('Error loading calendar data:', error);
       //     alert('Error loading calendar data: ' + error.message);
        }
    }






    async function updateCalendarStatus(selectElement, id) {
        const newStatus = selectElement.value;
       const email = selectElement.parentElement.parentElement.querySelector('td:first-child').textContent;
        const selectedOptionText = selectElement.options[selectElement.selectedIndex].text; 


        const url = 'https://kvxswebzyfogzgiclagy.supabase.co';
        const key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imt2eHN3ZWJ6eWZvZ3pnaWNsYWd5Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3MDg0NjA5NDcsImV4cCI6MjAyNDAzNjk0N30.hLJFmnkA-2oNgXoJT7-aRIo0vHD_V8QFvqtYz1AkK_Q';
        const _supabase = supabase.createClient(url, key);
        try {
            const { data, error } = await _supabase
                .from('Calendar')
                .update({ status: newStatus })
                .eq('id', id);
            if (error) {
                throw error;
            }

            loadCalendarTable();
            sendCalendarEmail(email, newStatus, selectedOptionText);


            console.log('Status updated successfully:', data);
        } catch (error) {
            console.error('Error updating status:', error);
       //     alert('Error updating status: ' + error.message);
        }
    }


    loadCalendarTable();




    function sendCalendarEmail(email, newStatus, selectedOptionText) {
    $.ajax({
        type: 'POST',
        url: 'send.php',
        data: {
            email: email,
            newStatus: newStatus,
            subject: 'Ažuriran status kalendara',
            message: `Vaš termin za venčanje je ažuriran. Sada je zvanično potvrđen
             status termina kao ${selectedOptionText}. Zahvaljujemo se što koristite naše usluge. Ukoliko imate dodatnih pitanja ili želite izmeniti nešto vezano za vaš termin, slobodno nas kontaktirajte. Vaše zadovoljstvo nam je na prvom mestu i radujemo se mogućnosti da vam pružimo nezaboravno iskustvo.

Srdačan pozdrav,
Fotografski studio Dunjić`

        },
        success: function (response) {
            console.log('Calendar email poslat: ' + response);
        },
        error: function (xhr, status, error) {
            console.error('Greška prilikom slanja Calendar emaila:', error);
        }
    });
}





    function navbar() {
        var navbar = document.querySelector('.navbar');
        var logoContainer = document.querySelector('.logo-container');
        navbar.classList.add('sticky');
        logoContainer.classList.add('hide-logo');
    }
    navbar();
</script>

















<?php include "ytlogin.php"; ?>
<?php include "1footer.php"; ?>