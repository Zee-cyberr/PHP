<?php
    $date_achat = $_POST['date_achat'];
    $references = $_POST['Reference'];
    $designations = $_POST['Designation'];
    $prix_unitaires = $_POST['Prix_unitaire'];
    $quantites = $_POST['Quantite_achete'];


?>
<table border="1">
        <tr bgcolor="black" style="color: gold">
            <th>Reference</th>
            <th>Designation</th>
            <th>Prix_unitaire</th>
            <th>Quantite_achete</th>
        </tr>
        <?php $sum = 0;
            $qtte = 0 ?>
        <?php for ($i = 0; $i < count($references); $i++): ?>
            <tr>
                <td><?php echo $references[$i]; ?></td>
                <td><?php echo $designations[$i]; ?></td>
                <td><?php echo $prix_unitaires[$i]; ?></td>
                <td><?php echo $quantites[$i]; ?></td>
            </tr>
            <?php 
                
                $sum = $prix_unitaires[$i] + $sum;
                $qtte = $quantites[$i] + $qtte
            ?>
            
        <?php endfor; ?>

        <tr>
            <td colspan="2"><p>Toatal</p></td>
            <td><?php echo $sum ?></td>
            <td><?php echo $qtte ?></td>
        </tr>

        
    </table>