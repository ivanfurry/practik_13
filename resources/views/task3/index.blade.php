<h2>Список пользователей</h2>
@if(session('status'))
    <p style="color:green">{{ session('status') }}</p>
@endif
<ul>
    @foreach($users as $user)
        <li>{{ $user }}</li>
    @endforeach
</ul>
<br><a href="{{ route('verify') }}">← Назад</a>