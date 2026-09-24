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
<h2>Opis miejsca</h2>
<section>
<?php
if(isset($_GET['idObiekt'])){
	$idObiekt=$_GET['idObiekt'];

$zap2="SELECT o.plik, o.nazwa, o.nazwaCechy, o.wartoscCechy, o.opis, r.rodzaj FROM obiekty o, rodzaje r WHERE r.idRodzaj=o.idRodzaj AND o.idObiekt='$idObiekt';";
$wynik2=mysqli_query($link, $zap2);
$row=mysqli_fetch_array($wynik2);
echo"<img src='$row[0]' alt='$row[1]'>";
echo"<h2>$row[1]</h2>";
echo"<h3>$row[5]</h3>";
echo"<p>$row[2]: $row[3]</p>";
echo"<p>$row[4]</p>";
}
?>
</section>
</main>
<footer>
<hr>
<p>Autor: 1234567890</p>
</footer>
</body>
</html>