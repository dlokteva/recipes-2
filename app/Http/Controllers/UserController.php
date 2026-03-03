<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{   
    public function showRegisterForm()
    {
        return view('register');
    }

    public function showLoginForm() 
    {
        return view('login');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $request->validated();

        $user = new User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->avatar_path = 'images/placeholder.jpg';
        $user->save();

        return redirect()->route('loginForm')->with('message', 'Вы успешно зарегистрировались!');
        
    }

    //вход в аккаунт
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
 
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
 
            return redirect()->route('recipes.index')->with('message', 'Вы вошли в аккаунт, круто!!!! :))))');
        }
 
        return back()->withErrors([
            'email' => 'Ошибся, братан',
        ])->onlyInput('email');
    }

    //выход из аккаунта
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
    
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/');
    }

    public function index(Request $request, User $user) 
    {
        if ($request->sorting == 'old') {
            $recipes = $user->recipes()->orderBy('created_at')->paginate(5);
        } else {
            $recipes = $user->recipes()->orderByDesc('created_at')->paginate(5);
        }
        
        return view('profiles.index', compact('user', 'recipes'));
    }

    public function edit(User $user)
    {
        return view('profiles.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|min:2|max:50',
            'about' => 'required|min:5|max:500',
            'avatar_path' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user->name = $request->name;
        $user->about = $request->about;

        if($request->hasFile('avatar_path')) {
            Storage::disk('public')->delete($user->avatar_path);
            $avatar_path = $request->file('avatar_path')->store('images', 'public');
            $user->avatar_path = $avatar_path;
        }
        
        $user->save();

        return redirect()->route('profiles.index', compact('user'))->with('message', 'Профиль обновлен');
    }
}
