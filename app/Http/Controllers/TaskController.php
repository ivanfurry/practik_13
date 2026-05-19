<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Задание 1: Редирект с одного действия на другое
    public function task1Source()
    {
        // Редирект по относительному URL (как в примере из документации)
        return redirect('task1/target');
    }

    public function task1Target()
    {
        return view('task1.target', ['message' => 'Редирект на другое действие выполнен (Задание 1)']);
    }

    // Задание 2: Форма с числом, редирект если 1-10
    public function task2Form()
    {
        return view('task2.form');
    }

    public function task2Submit(Request $request)
    {
        $request->validate([
            'number' => 'required|integer|between:1,10',
        ]);

        // Если валидация прошла, выполняем редирект на успешную страницу
        return redirect()->route('task2.success');
    }

    public function task2Success()
    {
        return view('task2.success', ['message' => 'Число принято! Редирект выполнен (Задание 2)']);
    }

    // Задание 3 & 4: Форма добавления юзера -> редирект на список
    public function task3Index()
    {
        $users = ['Admin', 'User1', 'User2'];
        return view('task3.index', compact('users'));
    }

    public function task3Create()
    {
        return view('task3.create');
    }

    public function task3Store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Имитация сохранения в БД
        session()->flash('user_created', $request->name);

        // Задание 4: Редирект на страницу со списком юзеров
        return redirect()->route('task3.index')->with('status', 'Пользователь успешно сохранён!');
    }

    // Задание 5: Редирект на именованный маршрут
    public function task5Source()
    {
        return redirect()->route('task5.target');
    }

    public function task5Target()
    {
        return view('task5.target', ['message' => 'Редирект на именованный маршрут выполнен (Задание 5)']);
    }

    // Задание 6: Редирект на именованный маршрут с параметром
    public function task6Source()
    {
        // Передаём массив параметров вторым аргументом
        return redirect()->route('task6.target', ['id' => 42]);
    }

    public function task6Target($id)
    {
        return view('task6.target', ['message' => "Редирект на именованный маршрут с ID: {$id} (Задание 6)"]);
    }
}