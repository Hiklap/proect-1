@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Личный кабинет</div>
            <div class="card-body">
                <h5>Добро пожаловать, {{ Auth::user()->full_name }}!</h5>
                <p>Email: {{ Auth::user()->email }}</p>
                <p>Телефон: {{ Auth::user()->phone }}</p>
                <a href="/create-request" class="btn btn-primary">Создать новую заявку</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Выйти</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection