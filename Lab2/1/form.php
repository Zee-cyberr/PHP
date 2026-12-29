<?php

    $date_achat = $_POST['date_achat'];
    $nombre_produits = $_POST['nombre_produits'];


?>

<fieldset>
    <?php
        echo "Date d'achat : " . $date_achat . "<br>";
        echo "Nombre des produits : " . $nombre_produits;
    ?>

    <form action="affichage.php" method="POST">
        
        

        <?php for ($i = 0; $i < $nombre_produits; $i++): ?>
            <fieldset>
                <legend>Produit <?php echo $i + 1; ?></legend>
                
                <label>Reference : </label>
                <input type="number" name="Reference[]">
                <br>
                
                <label>Designation : </label>
                <input type="text" name="Designation[]">
                <br>
                
                <label>Prix unitaire : </label>
                <input type="number" name="Prix_unitaire[]">
                <br>
                
                <label>Quantite achete : </label>
                <input type="number" name="Quantite_achete[]">
            </fieldset>
        <?php endfor; ?>

        <input type="submit" value="Envoyer">
        <input type="reset" value="Annuler">
    </form>
</fieldset>