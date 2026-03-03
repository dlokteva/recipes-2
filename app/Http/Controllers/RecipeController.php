<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecipeController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $sorting = $request->get('sorting');
    
        $query = Recipe::query();
    
        if ($sorting === 'old') {
            $query->orderBy('created_at');
        } else {
            $query->orderByDesc('created_at');
        }
    
        $recipes = $query->paginate(6);
    
        return view('recipes.index', compact('recipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('recipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'title' => 'required|min:5|max:255',
            'text' => 'required|min:5|max:500',
            'time' => 'required|integer|min:0',
            'difficulty' => 'required|in:Легкая,Средняя,Сложная',
            'img_path' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $recipe = new Recipe;
        $recipe->title = $request->title;
        $recipe->text = $request->text;
        $recipe->time = $request->time;
        $recipe->difficulty = $request->difficulty;
        $recipe->user_id = Auth::id();

        $img_path = $request->file('img_path')->store('images', 'public');
        $recipe->img_path = $img_path;
        $recipe->save();

        return redirect()->route('recipes.show', compact('recipe'))->with('message', 'Рецепт создан');

    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {
        return view('recipes.edit', compact('recipe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            'title' => 'required|min:5|max:255',
            'text' => 'required|min:5|max:500',
            'time' => 'required|integer|min:0',
            'difficulty' => 'required|in:Легкая,Средняя,Сложная',
            'img_path' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $recipe->title = $request->title;
        $recipe->text = $request->text;
        $recipe->time = $request->time;
        $recipe->difficulty = $request->difficulty;
        $recipe->user_id = Auth::id();

        if($request->hasFile('img_path')) {
            Storage::disk('public')->delete($recipe->img_path);
            $img_path = $request->file('img_path')->store('images', 'public');
            $recipe->img_path = $img_path;
        }
        
        $recipe->save();

        return redirect()->route('recipes.show', compact('recipe'))->with('message', 'Рецепт обновлен');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        Storage::disk('public')->delete($recipe->img_path);
        $recipe->delete();
        
        return redirect()->route('recipes.index')->with('message', 'Рецепт удален');
    }
}
