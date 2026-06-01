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
    <title>Articles</title>
    <link rel="stylesheet" type="text/css" href="myproject.css" media="all"/>
</head>

<body style="background-image: url(d21210bc6d8e1c9d6808e48f86d0591f.jpg);">

    <form method="post" action="action.php">
        <fieldset>
            <p>📦 Articles</p>
            Design    <input type="text" name="design"    value=""><br>
            Prix      <input type="text" name="prix"      value=""><br>
            Catégorie <input type="text" name="categorie" value=""><br>
            <br>
            <div style="display:flex;justify-content:center;align-items:center;gap:100px;">
                <input type="reset"  name="effacer" value="Effacer"     class="button">
                <!-- ✅ <a> remplacé par onclick -->
                <input type="button" name="retour"  value="Retour"      class="button"
                       onclick="window.location.href='voirarticle.php'">
                <input type="submit" name="inscrire" value="Enregistrer" class="button">
            </div>
        </fieldset>
    </form>

    <?php if (isset($_GET['erreur'])): ?>
        <?php if ($_GET['erreur'] === 'champs_vides'): ?>
            <p style="color:red;">⚠️ Veuillez remplir tous les champs.</p>
        <?php elseif ($_GET['erreur'] === 'prix_invalide'): ?>
            <p style="color:red;">❌ Le prix doit être un nombre positif.</p>
        <?php elseif ($_GET['erreur'] === 'id_existant'): ?>
            <p style="color:red;">❌ Cet ID article existe déjà.</p>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_GET['succes'])): ?>
        <p style="color:green;">✅ Article enregistré avec succès !</p>
    <?php endif; ?>

</body>
</html> <!-- ✅ Balise fermante ajoutée -->