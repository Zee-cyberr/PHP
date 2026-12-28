<?php 
$A=0; 
$T=array($A++=>"Janvier",$A=>"Février","Mars",$A++=>"Avril"); 
$Clients=array( array("code"=>"123","Nom"=>"Alami","Prenom"=>"Salima"), array("code"=>"124","Nom"=>"MOHTADI","Prenom"=>"Samir"), array("code"=>"125","Nom"=>"ANDALOUSSI","Prenom"=>"Karim") ); 

foreach($T as $indice=>$valeur){
    echo "$indice : $valeur";
}


echo "<table border=1 >";
echo "<tr>
        <th> code</th>            
        <th> Nom</th>
        <th> Prenom</th>
    </tr>";
foreach($Clients as $client){
    echo"<tr>";
    echo "<td> $client[code]</td>";
    echo "<td> $client[Nom]</td>";
    echo "<td> $client[Prenom]</td>";
    echo "</tr>";
    }



echo "</table>"
?>