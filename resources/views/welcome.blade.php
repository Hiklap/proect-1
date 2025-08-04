<!-- resources/views/welcome.blade.php -->
@extends('layouts.app')

@section('title', 'Добро пожаловать')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Добро пожаловать</div>
            <div class="card-body">
                <p>Вы уже зарегистрированы? <a href="{{ route('login') }}">Войти</a></p>
                <p>Еще нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
            </div>
        </div>
    </div>
</div>
@endsection