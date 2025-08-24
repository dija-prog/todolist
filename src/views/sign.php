<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/home.css">
    <title>sign</title>
</head>
<body>
    <form action="index.php?page=sign" method="POST">
        <div class="form-group">
            <label for="name">prénom</label>
            <input type="text" id="name" name="name" placeholder="prénom" >
            
        </div>

        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" placeholder="Ex: exemple@mail.com">
            <div class="form-text">Nous ne partagerons jamais votre email.</div>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe">
        </div>

        <button type="submit">Soumettre</button>
    
    </form>
</body>
</html>