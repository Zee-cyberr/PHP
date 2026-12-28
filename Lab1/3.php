<?php
    $lignes = file("nom.txt");
    foreach ($lignes as $l){
        $T = explode("#", $l);
        $nom[]= array("code"=>$T[0],
                       "Nom"=>$T[1],
                       "Prenom"=>$T[2]
                        );
    }


    echo "<table border=1";
        echo "<tr>
                <td>code</td>
                <td>nom</td>
                <td>prenom</td>    
            </tr>";

        foreach ($nom as $n){
            echo "<tr>
                <td>{$n['code']}</td>
                <td>{$n['Nom']}</td>
                <td>{$n['Prenom']}</td>           
            
            </tr>";


        };

    echo "</table>";

?>