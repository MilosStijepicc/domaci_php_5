<?php

    // ["cijena"]=> "100" ["vrstaProizvoda"]=> "Hrana" ["Porez"]=> "on"
    $cijena = $_GET["cijena"];
    $vrstaProizvoda = $_GET["vrstaProizvoda"];

    if($vrstaProizvoda == "Hrana"){
        $cijena = $cijena + 50;
    }
    else if($vrstaProizvoda == "Oprema za racunare"){
        $cijena = $cijena + 350;
    }
    
    if(isset($_GET["Porez"])){
        $cijena = $cijena * 1.10 ;
    }
    
    echo $cijena;
    

?>