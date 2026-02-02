<!DOCTYPE html>
<html>
<head>
    <title>Ma Todo List</title>
</head>
<body>
    <h1>Ma Todo List</h1>
    
    <form action="index.php?action=add" method="POST">
        <input type="text" name="title" placeholder="Nouvelle tâche" required>
        <button type="submit">Ajouter</button>
    </form>

    <ul>
        <?php foreach ($tasks as $task): ?>
            <li>
                <span style="<?= $task['status'] ? 'text-decoration: line-through;' : '' ?>">
                    <?= htmlspecialchars($task['title']) ?>
                </span>
                
                <a href="index.php?action=toggle&id=<?= $task['id'] ?>">[Fait/Pas fait]</a>
                <a href="index.php?action=edit&id=<?= $task['id'] ?>">[Modifier]</a>
                <a href="index.php?action=delete&id=<?= $task['id'] ?>" onclick="return confirm('Supprimer ?')">[Supprimer]</a>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>