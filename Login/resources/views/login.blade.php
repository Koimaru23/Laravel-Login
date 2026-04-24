<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        form {
            max-width: 300px;
        }

        input,
        button {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }

        button {
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <h2>Iniciar Sesión</h2>

    <form method="POST" action="/login">
        @csrf
        @if($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p> @endif

        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <br>
    <a href="/registrar">¿No tienes cuenta? Regístrate aquí</a>
</body>

</html>