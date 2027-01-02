function oblicz(){
    let litry = Number(document.getElementById("litry").value);
    let koszt = 6 * litry;
    document.getElementById("wynik").innerHTML = "Do zapłaty: " +koszt+ " zł";
}

function wycena(){
    let waga = Number(document.getElementById("waga").value);
    let ekspres = document.getElementById("ekspres");
    let cena;
        if(waga <= 5){
            cena = 15;
        }
        else if(waga > 5){
            cena = 25;
        }
        if(ekspres.checked){
            cena = (cena+10);
        }
    document.getElementById("koszt").innerHTML = "Koszt przesyłki: " +cena+ " zł"; 
}
function wyswietl(){
    let imie = document.getElementById("imie").value;
    let wynik = document.getElementById("wynik");
    wynik.innerHTML = "Witaj, " + imie + "!";
}