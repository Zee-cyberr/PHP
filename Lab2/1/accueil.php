<?php
    echo '
        <p>Gestion des produits</p>
        <fieldset>
            <form action="form.php" method="POST">
                <label><b>Date d’achat :</b></label>
                <input type="date" name="date_achat">
                <br>
                <label><b>Nombre des produits :</b></label>
                <input type="number" name="nombre_produits">
                <br>
                <input type="submit" value="Envoyer">
                <input type="reset" value="Annuler">
            </form>
        </fieldset>
    ';
?>