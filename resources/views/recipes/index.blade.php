@extends('layouts.app')
@section('content')

@auth
    <a href="{{ route('recipes.create') }}" class="my-3 btn btn-primary">Создать рецепт</a>
@endauth

    <form method="GET" action="{{ route('recipes.index') }}" id="sorting-form">
        <select class="form-select" aria-label="Default select example" id="form-select" name="sorting">
        <option value="new" {{ request('sorting', 'new') == 'new' ? 'selected' : '' }}>Сначала новые</option>
        <option value="old" {{ request('sorting') == 'old' ? 'selected' : '' }}>Сначала старые</option>
        </select>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            $('#form-select').on('change', function(e) {
                $('#sorting-form').submit();
            });
        }, false); 
    </script>
        
        
        <div class="row row-cols-1 row-cols-md-3 g-4 mt-3">
        @foreach ($recipes as $recipe)
            @include('layouts._recipe', ['recipe' => $recipe])
        @endforeach
        </div>
        <div class="pagination my-2">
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

