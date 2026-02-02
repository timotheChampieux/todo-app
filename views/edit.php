<!DOCTYPE html>
<html>
<head><title>Modifier</title></head>
<body>
    <h1>Modifier la tâche</h1>
    <form action="index.php?action=edit&id=<?= $task['id'] ?>" method="POST">
        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
        <button type="submit">Enregistrer</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>