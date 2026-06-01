<?php session_start();
if(!isset($_SESSION['id'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Vente</title>
    <link rel="stylesheet" type="text/css" href="myproject.css" media="all"/>
</head>

<body style="background-image: url(d21210bc6d8e1c9d6808e48f86d0591f.jpg);">

    <form method="post" action="vente.php">
        <fieldset>
            <p>🛒 Enregistrement de la vente</p>
            Entrez vos coordonnées svp<br><br>

            <!-- ✅ id_client supprimé -->
            Nom        <input type="text"  name="nom"     value=""><br>
            Prénom     <input type="text"  name="prenom"  value=""><br>
            Adresse    <input type="text"  name="adresse" value=""><br>
            Ville      <input type="text"  name="ville"   value=""><br>
            Mail       <input type="email" name="mail"    value=""><br>

            <p>Article</p>
            <!-- ✅ id_article supprimé, Design ajouté -->
            Design     <input type="text"   name="design"     value=""><br>
            Catégorie  <input type="text"   name="categorie"  value=""><br>
            Quantité commandée <input type="number" name="qte_comm" value="" min="1"><br>
            <br>

            <input type="button" value="+Ajouter un nouvel article" class="button"
                   onclick="window.location.href='effectuer.php'">
            <br>

            <p>Bon de commande</p>
            <!-- ✅ id_comm supprimé, date et montant conservés -->
            Date de commande <input type="date" name="date"    value=""><br>
            Montant          <input type="text" name="montant" value=""><br>
            <br>

            <div style="display:flex;justify-content:center;align-items:center;gap:100px;">
                <input type="reset"  name="effacer" value="Effacer" class="button">
                <input type="button" name="retour"  value="Retour"  class="button"
                       onclick="window.location.href='accueil.php'">
                <input type="submit" name="acheter" value="Acheter" class="button">
            </div>
        </fieldset>
    </form>

    <?php if (isset($_GET['erreur'])): ?>
        <?php
        $messages = [
            'champs_vides'       => '⚠️ Veuillez remplir tous les champs.',
            'qte_invalide'       => '❌ La quantité doit être un nombre positif.',
            'montant_invalide'   => '❌ Le montant doit être un nombre positif.',
            'article_inexistant' => '❌ Cet article n\'existe pas dans la base.',
            'erreur_insertion'   => '❌ Une erreur est survenue, veuillez réessayer.',
        ];
        $erreur = $_GET['erreur'];
        if (isset($messages[$erreur])) {
            echo '<p style="color:red;">' . $messages[$erreur] . '</p>';
        }
        ?>
    <?php endif; ?>

    <?php if (isset($_GET['succes'])): ?>
        <p style="color:green;">✅ Vente enregistrée avec succès !</p>
    <?php endif; ?>

</body>
</html>