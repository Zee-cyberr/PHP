<form action="connexion.php" method="post">


    <label for="">Login</label>
    <input type="text" name="login" id="">
    <label for="">Password</label>
    <input type="password" name="password" id="">
    <input type="submit" value="Se connecter">


</form>

<?php 
if (isset($_GET['login']))
    echo '<font color="red" ><strong> erreur login ou mdp !!!</strong> </font>' ;

 ?>