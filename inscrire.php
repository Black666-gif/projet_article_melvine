<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Inscription</title>
<link rel="stylesheet" type="text/css" href="myproject.css" media="all"/>
</head>
<body>

<form method="post" action="inscription.php">
<fieldset>
    <p>📝 Inscription</p>
    Id       <input type="text"     name="id"       >*<br>
    Nom      <input type="text"     name="nom"      ><br>
    Prénom   <input type="text"     name="prenom"   ><br>
    Contact  <input type="text"     name="contact"  ><br>
    Login    <input type="text"     name="login"    >*<br>
    Password <input type="password" name="password" >*<br>
    <br>
    <div style="display:flex;justify-content:center;align-items:center;gap:100px;">
        <input type="reset"  value="Effacer"    class="button">
        <a href="index.php"><input type="button" value="Retour" class="button"></a>
        <input type="submit" value="S'inscrire" class="button">
    </div>
</fieldset>
</form>

<?php if (isset($_GET['erreur'])): ?>
    <?php if ($_GET['erreur'] === 'champs_vides'): ?>
        <p style="color:red;">⚠️ Veuillez remplir tous les champs obligatoires.</p>
    <?php elseif ($_GET['erreur'] === 'login_existant'): ?>
        <p style="color:red;">❌ Ce login est déjà utilisé.</p>
    <?php elseif ($_GET['erreur'] === 'id_existant'): ?>
        <p style="color:red;">❌ Cet ID existe déjà.</p>
    <?php endif; ?>
<?php endif; ?>

<?php if (isset($_GET['succes'])): ?>
    <p style="color:green;">✅ Inscription réussie ! Connectez-vous.</p>
<?php endif; ?>

</body>
</html>