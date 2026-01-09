<?php

    //["broj_1"]=> "50" ["broj_2"]=> "10" ["vrstaRacunice"]=> "Sabiranje"

    $vrstaRacunice = $_GET["vrstaRacunice"];
    $broj1 = $_GET["broj_1"];
    $broj2 = $_GET["broj_2"];

    if($vrstaRacunice == "Sabiranje"){
        $zbir = $broj1 + $broj2;
        echo $zbir;
    }
    else if($vrstaRacunice == "Oduzimanje"){
        $razlika = $broj1 - $broj2;
        echo $razlika;
    }

?>