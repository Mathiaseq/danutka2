function oblicz(){
    let litry = Number(document.getElementById("litry").value);
    let koszt = 6 * litry;
    document.getElementById("wynik").innerHTML = "Do zapłaty: " +koszt+ " zł";
}

function wycena(){
    let waga = document.getElementById("waga").value;
    let expres = document.getElementById("expres").value;
    document.getElementById("koszt").innerHTML = "Koszt przesyłki: " ++ " zł"; 
}