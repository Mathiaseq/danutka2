<!DOCTYPE html>
<html lang='PL-pl'>
<head>
<meta charset='UTF-8'>
<title>Islandia</title>
<link rel='stylesheet' type='text/css' href='styl.css'>
</head>
<body>
<header>
<h1><a href='islandia.php'>Zwiedzaj Islandię</a></h1>
</header>
<aside>
<h3>Do zwiedzania</h3>
<ul>
<li>Wodospady:
<ol>
<?php
$link=mysqli_connect("localhost", "root", "", "islandia");
$zap3="SELECT nazwa FROM obiekty WHERE idRodzaj = 10 AND panstwo = 'Islandia';";
$wynik3=mysqli_query($link, $zap3);
while($element=mysqli_fetch_array($wynik3)){
	echo"<li>$element[0]</li>";
}
?>
</ol>
</li>
<li>Siegliska zwierząt:
<ol>
<?php
$zap4="SELECT nazwa FROM obiekty WHERE idRodzaj = 14 AND panstwo = 'Islandia';";
$wynik4=mysqli_query($link, $zap4);
while($element4=mysqli_fetch_array($wynik4)){
	echo"<li>$element4[0]</li>";
}
?>
</ol>
</li>
</ul>
</aside>
<main>
<h2>Galeria</h2>
<section>
<?php
$zap1="SELECT idObiekt, plik, nazwa FROM obiekty WHERE panstwo = 'Islandia';";
$wynik1=mysqli_query($link, $zap1);
while($parametr=mysqli_fetch_array($wynik1)){
	echo"<a href='obiekty.php?idObiekt={$parametr[0]}'><img src='$parametr[1]' alt='$parametr[2]' title='$parametr[2]' class='miniatury'></a>";
}
mysqli_close($link);
?>
</section>
</main>
<footer>
<hr>
<p>Autor: 1234567890</p>
</footer>
</body>
</html>