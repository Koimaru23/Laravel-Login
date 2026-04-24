<form method="POST" action="/cambiar-password">
    @csrf
    <h2>Cambiar Contraseña</h2>

    @if(session('mensaje')) <p style="color: green;">{{ session('mensaje') }}</p> @endif
    @if($errors->any()) <p style="color: red;">{{ $errors->first() }}</p> @endif

    <input type="password" name="password_actual" placeholder="Contraseña Actual" required><br><br>
    <input type="password" name="password_nueva" placeholder="Nueva Contraseña" required><br><br>
    <button type="submit">Actualizar Contraseña</button>
</form>

<br>
<a href="/dashboard">Volver al inicio</a>