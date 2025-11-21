<link href="dark2.css" rel="stylesheet">
<div class="form-check form-switch mx-4">
        <input class="form-check-input p-2"
        type="checkbox"
        role="switch"
        id="flexSwitchCheckChecked"
        checked
        onclick="funkcija()" />
    </div>


    <script>
    function funkcija() {
    var darkmode = document.querySelectorAll('.dark, .light');
    var slike;
    darkmode.forEach(function(deo) {
        if (deo.classList.contains('dark')) {
            deo.classList.remove('dark');
            deo.classList.add('light');
            slike = deo.querySelectorAll('.partners img');
            slike.forEach(function(slika) {
                slika.src = slika.src.replace('logos2/', 'logos/');
            });
        } else if (deo.classList.contains('light')) {
            deo.classList.remove('light');
            deo.classList.add('dark');
            slike = deo.querySelectorAll('.partners img');
            slike.forEach(function(slika) {
                slika.src = slika.src.replace('logos/', 'logos2/');
            });
        }
    });
}

</script>
