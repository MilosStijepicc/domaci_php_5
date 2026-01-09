<?php

    //http://localhost/predavanje_5/podaci.php?provjeraSigurnosti=on

    if(isset($_GET["provjeraSigurnosti"])){
        echo $_GET["provjeraSigurnosti"];
    }
    else{
        echo "Niste cekirali sigurnost";
    }

?>