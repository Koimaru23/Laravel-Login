<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

Route::get('/', function () {
    return redirect('/login'); });
Route::get('/login', function () {
    return view('login'); })->name('login');
Route::get('/registrar', function () {
    return view('registrar'); });

Route::get('/dashboard', function () {
    return "<h1>¡Bienvenido, " . Auth::user()->name . "!</h1>
            <a href='/cambiar-password'>Cambiar mi contraseña</a> <br><br>
            <form method='POST' action='/logout'> " . csrf_field() . " <button type='submit'>Cerrar Sesión</button> </form>";
})->middleware('auth');

Route::get('/cambiar-password', function () {
    return view('cambiarContra'); })->middleware('auth');

Route::post('/registrar', function (Request $request) {
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);
    Auth::login($user);
    return redirect('/dashboard');
});

//Iniciar sesion
Route::post('/login', function (Request $request) {
    $credenciales = $request->only('email', 'password');

    if (Auth::attempt($credenciales)) {
        return redirect('/dashboard');
    }
    return redirect('/login')->withErrors(['error' => 'Correo o contraseña incorrectos']);
});

//para el cambio de contraseña
Route::post('/cambiar-password', function (Request $request) {
    $user = Auth::user();

    if (!Hash::check($request->password_actual, $user->password)) {
        return back()->withErrors(['error' => 'La contraseña actual no es correcta']);
    }

    $user->password = Hash::make($request->password_nueva);
    $user->save();

    return back()->with('mensaje', '¡Contraseña actualizada con éxito!');
})->middleware('auth');

//Cerrar sesion
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
});
