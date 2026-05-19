<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Проверка редиректов</title>
    <style>body { font-family: sans-serif; padding: 20px; } ul { list-style: none; padding: 0; } li { margin: 10px 0; }</style>
</head>
<body>
    <h1>Проверка всех заданий по редиректам</h1>
    <ul>
        <li><a href="{{ route('task1.source') }}">Задание 1: Редирект с действия на действие</a></li>
        <li><a href="{{ route('task2.form') }}">Задание 2: Форма с числом (1-10) → редирект</a></li>
        <li><a href="{{ route('task3.create') }}">Задание 3: Форма добавления пользователя</a></li>
        <li><a href="{{ route('task3.index') }}">Задание 4: Список пользователей</a></li>
        <li><a href="{{ route('task5.source') }}">Задание 5: Редирект на именованный маршрут</a></li>
        <li><a href="{{ route('task6.source') }}">Задание 6: Редирект на маршрут с параметром</a></li>
    </ul>
</body>
</html>