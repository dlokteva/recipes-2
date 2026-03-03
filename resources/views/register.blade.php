@extends('layouts.app')
@section('content')
        <h1>Войти</h1>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Имя</label>
                <input type="text" class="form-control" id="name" aria-describedby="name" name="name" value="{{ old('name') }}">
                @error('name')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" aria-describedby="email" name="email" value="{{ old('email') }}">
                @error('email')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" class="form-control" id="password" name="password" value="{{ old('password') }}">
                @error('password')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                @error('password_confirmation')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
        <p>Уже есть аккаунт? <a href="{{ route('loginForm') }}">Войти</a></p>
@endsection