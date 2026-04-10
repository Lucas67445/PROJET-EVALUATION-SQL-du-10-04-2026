<!DOCTYPE html>
<html>
<head>
    <title>Formulaire d'ajout de tâche</title>
</head>
<body>
    <h1>Ajouter une tâche</h1>
    <form action="add.php"method="POST">
        <label for="task">Nom de la tâche:</label>
        <input type="text" id="task" name="task">
        <br><br>

        <label for="due_date">Date d'échéance :</label>
        <input type="date" id="due_date" name="due_date" required>
        <br><br>

        <button type="submit">Ajouter</button>
    </form>
    
    <title>Tableau de tâches</title>
    <form method="post">
        <input type="text" name="task" placeholder="Nouvelle tâche..." required>
        <button type="submit">Ajouter</button>
    </form>

</body>
</html>