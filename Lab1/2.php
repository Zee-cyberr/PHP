

<?php
    $lignes = file(".env");
    // var_dump($lignes);

    $serveur = explode (":", $lignes[0])[1];
    $utilisateur = explode (":", $lignes[1])[1];
    $mdp = explode (":",$lignes[2])[1];
    $BD = explode (":",$lignes[3])[1];


    echo "adresse est $serveur"


?>