<h1 class="heading" style="text-align: center;">
                Odaberite slobodan termin za Vaše venčanje
            </h1>
    <div class="calendar">
        <div class="calendar-header">
            <span class="month-picker" id="month-picker">February</span>
            <div class="year-picker">
                <span class="year-change" id="prev-year">
                    <pre><</pre>
                </span>
                <span id="year">2021</span>
                <span class="year-change" id="next-year">
                    <pre>></pre>
                </span>
            </div>
        </div>
        <div class="calendar-body">
            <div class="calendar-week-day">
                <div>Sun</div>
                <div>Mon</div>
                <div>Tue</div>
                <div>Wed</div>
                <div>Thu</div>
                <div>Fri</div>
                <div>Sat</div>
            </div>
            <div class="calendar-days"></div>
        </div>
        <div class="month-list"></div>
    </div>






    <div id="modal" class="modal">
    <div class="modal-content">
    <form id="modalForm">
        <span class="close">
            <ion-icon name="close"></ion-icon>
        </span>
        <h2 id="modal_naslov">Unesite dodatne informacije za ovaj termin</h2>
        <select id="termin-sati" required>
        <option disabled selected>Odaberi početno vreme termina</option>
            <option value="11">10:00</option>
            <option value="12">11:00</option>
            <option value="13">12:00</option>
            <option value="14">13:00</option>
            <option value="15">14:00</option>
            <option value="16">15:00</option>
            <option value="17">16:00</option>
            <option value="18">17:00</option>
            <option value="19">18:00</option>
            <option value="20">19:00</option>
        </select>
        <div class="combo-box-container">
            <select id="combo-box-1" required>
                <option disabled selected>Fotografije</option>
                <option value="0">0€</option>
                <option value="50">50€</option>
                <option value="100">100€</option>
                <option value="150">150€</option>
            </select>
            <select id="combo-box-2" required>
                <option disabled selected>Snimak</option>
                <option value="0">0€</option>
                <option value="70">70€</option>
                <option value="100">100€</option>
                <option value="150">150€</option>
            </select>
            <select id="combo-box-3" required>
                <option disabled selected>Dron</option>
                <option value="0">0€</option>
                <option value="150">150€</option>
                <option value="200">200€</option>
                <option value="250">250€</option>
            </select>
        </div>
        <input type="email" id="email" placeholder="E-mail" required>
        <input type="tel" id="telefon" placeholder="Broj telefona" required>
        <input type="text" id="lokacija" placeholder="Lokacija" required>
        <button type="submit" id="sacuvaj-termin">Sačuvaj termin</button>
        </form>
    </div>
</div>






    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script>        
        



                let calendar = document.querySelector('.calendar')
        const month_names = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
        isLeapYear = (year) => {
            return (year % 4 === 0 && year % 100 !== 0 && year % 400 !== 0) || (year % 100 === 0 && year % 400 ===0)
        }
        getFebDays = (year) => {
            return isLeapYear(year) ? 29 : 28
        }
       generateCalendar = (month, year) => {
    let calendar_days = calendar.querySelector('.calendar-days')
    let calendar_header_year = calendar.querySelector('#year')

    let days_of_month = [31, getFebDays(year), 31, 30, 31, 30, 31, 31, 30, 31, 30, 31]

    calendar_days.innerHTML = ''

    let currDate = new Date()
    let todayDate = currDate.getDate() // Dodajemo ovo da bismo dobili danasšnji datum
    let currentYear = currDate.getFullYear(); //current year za proveravanje
    let currentMonth = currDate.getMonth(); // Trenutni mesec za proveravanje

    if (month==null) month = currDate.getMonth()
    if (!year) year = currDate.getFullYear()

    let curr_month = `${month_names[month]}`
    month_picker.innerHTML = curr_month
    calendar_header_year.innerHTML = year

    // get first day of month
    let first_day = new Date(year, month, 1)

    for (let i = 0; i <= days_of_month[month] + first_day.getDay() - 1; i++) {
        let day = document.createElement('div')
        if (i >= first_day.getDay()) {
            day.classList.add('calendar-day-hover')
            day.innerHTML = i - first_day.getDay() + 1
            day.innerHTML += `<span></span>
                              <span></span>
                              <span></span>
                              <span></span>`
            if (i - first_day.getDay() + 1 === todayDate && year === currDate.getFullYear() && month === currDate.getMonth()) {
                day.classList.add('curr-date')
            }
            
            // Dodajemo klasu curr-date i danima pre trenutnog dana
            if (year < currentYear || (year === currentYear && i - first_day.getDay() + 1 < todayDate && year === currDate.getFullYear() && month === currDate.getMonth())) {
                day.classList.add('curr-date')
            }

            //curr-date za istu godinu ali manji mesec
            if (year === currentYear && month < currentMonth) {
                day.classList.add('curr-date');
            }

            const dateToCheck = new Date(year, month, i - first_day.getDay() + 1);
            checkIfDateExistsInDatabase(dateToCheck)
            .then(dateExists => {
                if (dateExists) {
                    day.classList.add('curr-date');
                }
            })
            .catch(error => {
                    console.error('Error checking date in database:', error);
                });



            // Kod za interaktivne dane
        day.addEventListener('click', () => {
            if (!day.classList.contains('curr-date')) {
                showModal(day.innerHTML);
                day.classList.add('kliknut');
            } else {
                // Ako je kliknut datum u prošlosti, prikaži poruku upozorenja
                alert('Fotografi nažalost ne mogu vratiti vreme unazad ili je termin već zauzet od nekog našeg klijenta, žao nam je :)');
            }
        });
         }



        calendar_days.appendChild(day)
             }
        }               








                // Funkcija za prikazivanje modalnog prozora
    function showModal(selectedDate) {
        let modal = document.getElementById('modal');
        let closeModal = modal.querySelector('.close');
        let saveButton = modal.querySelector('#sacuvaj-termin');
        let satiInput = modal.querySelector('#termin-sati');
        let telefonInput = modal.querySelector('#telefon');
        let emailInput = modal.querySelector('#email');
        let lokacijaInput = modal.querySelector('#lokacija');
        let fotografija0 = modal.querySelector('#combo-box-1');
        let snimak0 = modal.querySelector('#combo-box-2');
        let dron0 = modal.querySelector('#combo-box-3');

        modal.style.display = "block";

    // Kada korisnik klikne na X, zatvori modal
    closeModal.onclick = () => {
        modal.style.display = "none";
        document.querySelector('.calendar-day-hover.kliknut').classList.remove('kliknut');
    }
}






        let month_list = calendar.querySelector('.month-list')

        month_names.forEach((e, index) => {
            let month = document.createElement('div')
            month.innerHTML = `<div data-month="${index}">${e}</div>`
            month.querySelector('div').onclick = () => {
                month_list.classList.remove('show')
                curr_month.value = index
                generateCalendar(index, curr_year.value)
            }
            month_list.appendChild(month)
        })


        
        let month_picker = calendar.querySelector('#month-picker')

        month_picker.onclick = () => {
            month_list.classList.add('show')
        }

        let currDate = new Date()

        let curr_month = {value: currDate.getMonth()}
        let curr_year = {value: currDate.getFullYear()}

        generateCalendar(curr_month.value, curr_year.value)

        document.querySelector('#prev-year').onclick = () => {
            --curr_year.value
            generateCalendar(curr_month.value, curr_year.value)
        }

        document.querySelector('#next-year').onclick = () => {
            ++curr_year.value
            generateCalendar(curr_month.value, curr_year.value)
        }

        let dark_mode_toggle = document.querySelector('.dark-mode-switch')

        dark_mode_toggle.onclick = () => {
            document.querySelector('body').classList.toggle('light')
            document.querySelector('body').classList.toggle('dark')
        }


















        //funkcija za proveravanje supabase
       async function checkIfDateExistsInDatabase(date) {
        let startOfDay = new Date(date.getFullYear(), date.getMonth(), date.getDate(), 0, 0, 0);
        let endOfDay = new Date(date.getFullYear(), date.getMonth(), date.getDate(), 23, 59, 59);
        const { data, error } = await _supabase
            .from('Calendar')
            .select('status')
            .gte('vreme', startOfDay.toISOString()) // GTE (greater than or equal) - veće ili jednako od početka dana
            .lt('vreme', endOfDay.toISOString()); // LT (less than) - manje od kraja dana

        if (error) {
            console.error('Error checking date in database:', error);
            return false;
        }

        if (data.length > 0) {
        const statuses = data.map(entry => entry.status);
        // Provera da li je bilo koji status null ili 'prihvacen'
        if (statuses.some(status => status === null || status === 'prihvacen')) {
            return true;
        } else if (statuses.every(status => status === 'odbijen')) { // Provera da li su svi statusi 'odbijen'
            return false;
        }

    }
        return false;
    }
    
    </script>




















    <script src="https://unpkg.com/@supabase/supabase-js@2"></script>
    <script>
    
        document.addEventListener("DOMContentLoaded", function() {
            const url = 'https://kvxswebzyfogzgiclagy.supabase.co';
            const key = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Imt2eHN3ZWJ6eWZvZ3pnaWNsYWd5Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3MDg0NjA5NDcsImV4cCI6MjAyNDAzNjk0N30.hLJFmnkA-2oNgXoJT7-aRIo0vHD_V8QFvqtYz1AkK_Q';
            const _supabase = supabase.createClient(url, key);
            document.getElementById('modalForm').addEventListener('submit', saveCalendarData);
            async function saveCalendarData(event) {
                event.preventDefault();
                let email = event.target['email'].value;
                let telefon = event.target['telefon'].value;
                let lokacija = event.target['lokacija'].value;
                let termin = event.target['termin-sati'].value;
                let fotografija = event.target['combo-box-1'].value;
                let snimak = event.target['combo-box-2'].value;
                let dron = event.target['combo-box-3'].value;
                let selectedMonth = document.getElementById('month-picker').textContent;
                let selectedYear = document.getElementById('year').textContent;
                let selectedDay = document.querySelector('.calendar-day-hover.kliknut').textContent;
                document.querySelector('.calendar-day-hover.kliknut').classList.remove('kliknut');
                let monthIndex = month_names.findIndex(month => month.toLowerCase() === selectedMonth.toLowerCase());
                let selectedDate = new Date(selectedYear, monthIndex, selectedDay, termin, 0, 0);
                const loggedInUsers = getLoggedInUserFromLocalStorage();

                try {
        if (!loggedInUsers) {
            // Ako nema prijavljenih korisnika, prikaži poruku i prekini proces čuvanja kalendara
            alert('You must be logged in to save the calendar.');
            return;
        }

        // Postoji prijavljeni korisnik, čuvamo kalendar
        const { data: calendarData, error: calendarError } = await _supabase
            .from('Calendar')
            .insert([{ 
                email: email,
                telefon: telefon,
                lokacija: lokacija,
                slike: fotografija,
                snimak: snimak,
                dron: dron,
                vreme: selectedDate.toISOString()
            }]);
        
        if (calendarError) {
            throw calendarError;
        }

        console.log('Calendar data saved successfully:', calendarData);
        alert('Calendar data saved successfully!');

        generateCalendar(curr_month.value, curr_year.value);
    } catch (error) {
        console.error('Error saving calendar data:', error);
        alert('Error saving calendar data. Please try again.');
    }
        }
        });
        

        function getLoggedInUserFromLocalStorage() {
            const user = localStorage.getItem('loggedInUser');
            return user ? JSON.parse(user) : null;
        }



    </script>
