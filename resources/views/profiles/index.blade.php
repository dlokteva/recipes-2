@extends('layouts.app')
@section('content')
        <h1>Профиль автора {{ $user->name }}</h1>
        <div class="d-flex mb-3">
            <img src="{{ asset('storage/' . $user->avatar_path)}}" alt="{{ $user->name }}" width="300px">
            <div class="ms-2">
                <p>Имя: {{ $user->name }}</p>
                <p>О себе: {{ $user->about }}</p>
                @if (Auth::id() == $user->id)
                    <a href="{{ route('profiles.edit', $user) }}" class="btn btn-primary">Редактировать профиль</a>
                @endif
            </div>
        </div>

        <h2>Рецепты</h2>

        <form method="GET" action="{{ route('profiles.index', $user) }}" id="sorting-form">
            <select class="form-select" aria-label="Default select example" id="form-select" name="sorting">
                <option value="new"  {{ request()->sorting == 'new' ? 'selected' : '' }}>Сначала новые</option>
                <option value="old"  {{ request()->sorting == 'old' ? 'selected' : '' }}>Сначала старые</option>
            </select>
        </form>

        <div class="row row-cols-1 row-cols-md-3 g-4 my-3">
            @foreach ($recipes as $recipe)
                @include('layouts._recipe', $recipe)
            @endforeach 
        </div>
        <div class="pagination my-3">
            {{ $recipes->withQueryString()->links() }}
        </div>
        <style>
            .pagination {
                flex-direction: column;
            }

            .pagination .flex.flex-1{
                display: none;
            }

            .pagination p {
                display: none;
            }

            .pagination svg {
                max-width: 50px;
            }
        </style>
       
@endsection