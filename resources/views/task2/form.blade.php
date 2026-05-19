<h2>Задание 2: Введите число от 1 до 10</h2>
<form action="{{ route('task2.submit') }}" method="POST">
    @csrf
    <input type="number" name="number" required>
    <button type="submit">Отправить</button>
</form>
@error('number') <p style="color:red">{{ $message }}</p> @enderror
<br><a href="{{ route('verify') }}">← Назад</a>