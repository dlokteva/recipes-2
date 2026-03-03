@extends('layouts.app')
@section('content')
        <div class="d-flex justify-content-between mb-3">
            <div>
                <h1>{{ $recipe->title }}</h1>
                <p>Автор:
                <p><a href="{{ route('profiles.index', $recipe->user) }}"><img src="{{ asset('storage/' . $recipe->user->avatar_path)}}" alt="{{ $recipe->user->name }}" width="50px">{{ $recipe->user->name }}</p></a>
                <p class="text-muted m-1 fs-6">Сложность: {{ $recipe->difficulty }}</p>
                <p class="text-muted m-1 fs-6">Время приготовления: {{ $recipe->time }} минут</p>
                <p class="text-muted m-1 fs-6">Опубликовано: {{ $recipe->created_at }}</p>

                @if ($recipe->user_id == Auth::id())
                    <a href="{{ route('recipes.edit', $recipe) }}" class="btn btn-primary my-3">Редактировать рецепт</a>
                    <form action="{{ route('recipes.destroy', $recipe) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Удалить рецепт</button>
                    </form>
                @endif
                
            </div>

            <img src="{{ asset('storage/' . $recipe->img_path)}}" alt="{{ $recipe->user->name }}" class="w-25">
        </div>

        <p>{{ $recipe->text }}</p>
@endsection