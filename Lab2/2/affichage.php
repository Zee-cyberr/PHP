<?php

$donne=file('etudiants.txt');
foreach ($donne as $etudiant){
    $etd[] = explode ('#',$etudiant);}

?>


<center>

    <table border=1>
        <tr>
            <th>Code</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Sexe</th>
            <th>Langue</th>
            <th>Specialite</th>
            <th>Moyenne</th>
            <th colspan=2 ><a href='ajouter.php'>>Add</a></th>
        </tr>
        <?php foreach ($etd as $E) { ?>
            <tr>
                <td><?= $E[0] ?></td>
                <td><?= $E[1] ?></td>
                <td><?= $E[2] ?></td>
                <td><?= $E[3] ?></td>
                <td><?= $E[4] ?></td>
                <td><?= $E[5] ?></td>
                <td><?= $E[6] ?></td>
                <td></td>
                <td></td>
                
            </tr>

        <?php } ?>




    </table>
</center>