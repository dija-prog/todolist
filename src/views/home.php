<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/home.css">
    <title>Home</title>
</head>

<body>
    <form action="index.php?page=home" method="POST">
        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" placeholder="Ex: exemple@mail.com">
            <div class="form-text">Nous ne partagerons jamais votre email.</div>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe">
        </div>

        <div class="form-check">
            <input type="checkbox" id="check">
            <label for="check">Se souvenir de moi</label>
        </div>

        <button type="submit">Soumettre</button>

        <p>
        <a href="http://todolist.local/index.php?page=Password">Mot de passe oublié ? </a>
        </p>
        <p> Vous aves pas de compte ?
            <a href="http://todolist.local/index.php?page=sign">  Inscription </a>
        </p>
    </form>
</body>

</html>