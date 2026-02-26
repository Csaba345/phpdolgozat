<?php 
function tombTablazat(){
    $soforok = ["Nagy János", "Kiss Péter", "Kovács Anna", "Kiss János", "Nagy Péter"];
    $varosok = ["Budapest", "Debrecen", "Szeged", "Szolnok", "Győr"];
    $szamok = [];


    for ($i = 0; $i < count($soforok); $i++) {
        $szamok[] = rand(1, 300);
    }


    echo "<table border='1'>";
    echo "<tr>";
    $fejlec = ["Sofőr Neve", "Város", "Szám (1-300)"];
    foreach ($fejlec as $cim) {
        echo "<th>$cim</th>";
    }
    echo "</tr>";


    for ($i = 0; $i < count($soforok); $i++) {
        echo "<tr>";
        echo "<td>" . $soforok[$i] . "</td>";
        echo "<td>" . $varosok[$i] . "</td>";
        echo "<td>" . $szamok[$i] . "</td>";
        echo "</tr>";
    }
    }


?>