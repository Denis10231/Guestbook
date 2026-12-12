<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Гостевая книга</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Гостевая книга</h1>
    <div>  
        <?php foreach ($messages as $msg): ?>
            <p>
                Пользователь:
                <strong><?= htmlspecialchars($msg['name']) ?></strong>

             
                <a class="btn btn-edit"
                   href="index.php?editId=<?= (int)$msg['id'] ?>">Изменить</a>
                <a class="btn btn-delete"
                   href="index.php?deleteId=<?= (int)$msg['id'] ?>"
                   onclick="return confirm('Удалить эту запись?')">Удалить</a>

                <br>
                Сообщение: <?= htmlspecialchars($msg['message']) ?>
                <br>
                Время: <?= htmlspecialchars($msg['time']) ?>
            </p>
        <?php endforeach; ?>
    </div>

    <form action="index.php" method="post">
        <input type="text" name="name" placeholder="Введите ваше имя" required>
        <textarea name="message" class="small" placeholder="Добавьте запись" required></textarea>
        <button type="submit">Отправить</button>
    </form>
</main>
</body>
</html>