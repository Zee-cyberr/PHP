<?php

session_start();
if(!empty($_POST)){
    $login_saisi = $_POST['login'];
    $password_saisi = $_POST['password'];

    $donne_read = file_get_contents("utilisateurs.json");
    $donne_array = json_decode($donne_read , true);

    $existe = false ;

    foreach ($donne_array as $user)
        if ($user['login'] == $login_saisi && password_verify($password_saisi,$user['password'])){
            $existe = true ;
            $_SESSION['login']=$login_saisi;
            break;}

        if ($existe == true)
            header('location:affichage.php');
        
        else header ('location:login.php?login='.$login_saisi);
}
else header('location:login.php');

    
?>