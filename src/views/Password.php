<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié </title>
</head>
<body>
    <h2>Mot de passe oublié</h2>
    <form action="index.php?page=forgot" method="POST">
        <label for="email">Votre adresse email :</label>
        <input type="email" name="email" required>
        <button type="submit">Envoyer le lien</button>
    </form>    
</body>
</html>