<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Изменение записи гостевой книги</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Изменение записи гостевой книги</h1>
    <form action="index.php" method="post">
        <input type="hidden" name="idEdit" value="<?= htmlspecialchars($message['id']) ?>"> <!-- скрываем id -->
        <input type="text" name="nameEdit" placeholder="Введите ваше имя" value="<?= htmlspecialchars($message['name']) ?>"required>
        <textarea name="messageEdit" class="small" placeholder="Добавьте запись" required><?= htmlspecialchars($message['message']) ?></textarea>
        <button type="submit">Изменить</button>
    </form>
</main>
</body>
</html>