<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riénitialiser mot de passe </title>
</head>
<body>
    <h2>Réinitialiser le mot de passe</h2>
    <form action="index.php?page=reset" method="POST">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token']) ?>">
        <label for="password">Nouveau mot de passe :</label>
        <input type="password" name="password" required>
        <button type="submit">Réinitialiser</button>
    </form>

</body>
</html>