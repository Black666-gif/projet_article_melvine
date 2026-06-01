<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Accueil/connexion</title>
    <link rel="stylesheet" type="text/css" href="myproject.css" media="all"/>
</head>

<body>

    <form method="post" action="connexion.php">
        <fieldset>
            <p>🧑‍💻 Connexion</p>
            Login    <input type="text"     name="Login"    value=""><br>
            Password <input type="password" name="Password" value=""><br>
            <br>
            <div style="display:flex;justify-content:center;align-items:center;gap:100px;">
                <input type="button" name="inscrire" value="S'inscrire" class="button"
                       onclick="window.location.href='inscrire.php'">
                <input type="submit" name="connexion" value="Se connecter" class="button">
            </div>
        </fieldset>
    </form>

    <?php
        if (isset($_GET['erreur'])) {
            if ($_GET['erreur'] === 'champs_vides') {
                echo '<p style="color:red;">⚠️ Veuillez remplir tous les champs.</p>';
            } elseif ($_GET['erreur'] === 'identifiants_incorrects') {
                echo '<p style="color:red;">❌ Login ou mot de passe incorrect.</p>';
            }
        }
    ?>

</body>
</html>