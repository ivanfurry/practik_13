<h2>Задание 3: Добавить пользователя</h2>
<form action="{{ route('task3.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Имя пользователя" required>
    <button type="submit">Сохранить</button>
</form>
<br><a href="{{ route('verify') }}">← Назад</a>