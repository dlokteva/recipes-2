@extends('layouts.app')
@section('content')
        <h1>Редактировать профиль</h1>
        <form action="{{ route('profiles.update', $user) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Имя</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}">
                @error('name')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="about" class="form-label">О себе</label>
                <textarea class="form-control" id="about" rows="3" name="about">{{ old('about', $user->about) }}</textarea>
                @error('about')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="formFile" class="form-label">Аватарка</label>
                <input class="form-control" type="file" id="avatar_path" name="avatar_path" value="{{ old('avatar_path', $user->avatar_path) }}" accept="image/*">
                @error('avatar_path')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Подтвердить</button>
        </form>
@endsection