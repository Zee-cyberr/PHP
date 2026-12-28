<?php
$contenu=file_get_contents("etudiant.json");

$etudiants=json_decode($contenu,true);
foreach($etudiants as $E)
    if($E['code']=='C02')
        break;
$langues=array("Arabe"=>"","Français"=>"","Anglais"=>"","Espagnol"=>"");

$L=explode(',',$E['langues']);
foreach( $L as $valeur )
    $langues[$valeur]="checked";

$specialite=array("Télécommunication"=>"",
                 "Informatique"=>"",
                 "Cybersécurité"=>"",
                 "Logistique"=>""
                  );
$specialite[$E['specialite']]="selected";

?>
<form action="" method="">

    <label for="">Code</label>
    <input type="text" value="<?= $E['code'] ?>">
    <br>
    <label for="">Nom</label>
    <input type="text" value="<?=$E['nom']?>">
    <br>
    <label for="">Prenom</label>
    <input type="text" value="<?=$E['prenom']?>">
    <br>
    <label for="">sexe</label>
    <input type="radio" value = "masculain" <?= $E['sexe']=='M' ? 'checked':'' ?>>M
    <input type="radio" value="Féminin" <?=$E['sexe']=='F'?'checked':''?>>F
    <br>
    <label for="">Langue</label>
    <input type="checkbox"  value="Arabe" <?=$langues['Arabe']?>>Ar
    <input type="checkbox" value="Français" <?=$langues['Français']?>>Fr
    <input type="checkbox" value="Anglais" <?=$langues['Anglais']?>>Eng
    <input type="checkbox" value="Espagnol" <?=$langues['Espagnol']?>>Esp
    <br>
    <label for="">Specialite</label>
    <select name="Specialite" id="">
        <option value="Télécommunication" <?=$specialite['Télécommunication']?>>Télécommunication</option>
        <option value="Informatique" <?=$specialite['Informatique']?>>Informatique</option>
        <option value="Cybersécurité" <?=$specialite['Cybersécurité']?>>Cybersécurité</option>
        <option value="Logistique" <?=$specialite['Logistique']?>>Logistique</option>
    </select>
    


</form>
