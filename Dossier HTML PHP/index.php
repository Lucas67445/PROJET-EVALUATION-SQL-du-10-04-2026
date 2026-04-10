<!DOCTYPE html>
<html>
<head>
    <title>Formulaire de contact</title>
</head>
<body>
    <form method="POST" action="traitement.php">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom">

        <label for="email">Email :</label>
        <input type="email" id="email" name="email">

        <label for="objet">Objet :</label>
        <input type="text" id="objet" name="objet" >

        <label for="message">Message :</label>
        <textarea id="message" name="message" ></textarea>

        <button type="submit">Envoyer</button>
    </form>
</body>
</html>