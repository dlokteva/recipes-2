<div class="col">
    <div class="card h-100">
        <img src="{{ asset('storage/' . $recipe->img_path)}}" class="card-img-top" alt="{{ $recipe->title }}">
        <div class="card-body">
            <h5 class="card-title">{{$recipe->title}}</h5>
            <p class="card-text">{{Str::limit($recipe->text, 100, '...') }} 
                <a href="{{ route('recipes.show', $recipe) }}">Читатьполностью</a>
            </p>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center">

            <div>
                <p class="text-muted m-1 fs-6">Сложность: {{$recipe->difficulty}}</p>
                <p class="text-muted m-1 fs-6">Время приготовления: {{$recipe->time}} мин</p>
                <p class="text-muted m-1 fs-6">Опубликовано:  {{$recipe->created_at}}</p>
            </div>
            <div>
                <a href="{{ route('profiles.index', $recipe->user) }}">
                    <img src="{{ asset('storage/' . $recipe->user->avatar_path)}}" alt="{{ $recipe->user->name }}" width="50px">
                    <p>{{$recipe->user->name}}</p>
                </a>
            </div>
        </div>
    </div>
</div>