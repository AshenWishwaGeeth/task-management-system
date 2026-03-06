<?php

use App\Http\Controllers\Web\TaskViewController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Register auth scaffolding routes only when laravel/ui is installed.
if (class_exists('Laravel\\Ui\\UiServiceProvider')) {
    Auth::routes();
} else {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/register', function () {
        if (auth()->check()) {
            return redirect()->route('tasks.index');
        }

        return view('auth.register');
    })->name('register');

    Route::post('/register', function (Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tasks.index')->with('success', 'Account created successfully.');
    })->name('register.perform');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (Auth::attempt([
            $loginField => $credentials['login'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('tasks.index'));
        }

        return back()->withErrors([
            'login' => 'Invalid username/email or password.',
        ])->onlyInput('login');
    })->name('login.perform');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
}

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    // Task routes
    Route::get('/tasks', [TaskViewController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/trash', [TaskViewController::class, 'trash'])->name('tasks.trash');
    Route::get('/tasks/create', [TaskViewController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskViewController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [TaskViewController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [TaskViewController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [TaskViewController::class, 'destroy'])->name('tasks.destroy');
    
    // Soft delete routes
    Route::put('/tasks/{id}/restore', [TaskViewController::class, 'restore'])->name('tasks.restore');
    Route::delete('/tasks/{id}/force-delete', [TaskViewController::class, 'forceDelete'])->name('tasks.force-delete');
});