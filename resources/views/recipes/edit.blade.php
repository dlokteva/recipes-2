@extends('layouts.app')
@section('content')

    <h1>Редактировать рецепт {{ $recipe->title }}</h1>

    <form action="{{ route('recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label">Название рецепта</label>
                <input type="text" class="form-control" id="title" aria-describedby="emailHelp" name="title" value="{{ old('title', $recipe->title) }}">
                @error('title')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="difficulty" class="form-label">Сложность</label>
                <select class="form-select" aria-label="Default select example" id="difficulty" name="difficulty">
                    <option value="Легкая" {{ $recipe->difficulty == "Легкая" ? 'selected' : '' }}>Легкая</option>
                    <option value="Средняя" {{ $recipe->difficulty == "Средняя" ? 'selected' : '' }}>Средняя</option>
                    <option value="Сложная" {{ $recipe->difficulty == "Сложная" ? 'selected' : '' }}>Сложная</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="time" class="form-label">Время приготовления (мин)</label>
                <input type="number" class="form-control" id="time" name="time" value="{{ old('time', $recipe->time) }}">
                @error('time')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="formFile" class="form-label">Фото блюда</label>
                <input class="form-control" type="file" id="img_path" name="img_path" value="{{ old('img_path', $recipe->img_path) }}" accept="image/*">
                @error('img_path')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="text" class="form-label">Текст рецепта</label>
                <textarea class="form-control" id="text" rows="3" name="text">{{ old('text', $recipe->text) }}</textarea>
                @error('text')
                    <div class="alert alert-danger" role="alert">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Подтвердить изменения</button>
    </form>

@endsection