<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro</title>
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
    <h2>Crear Cuenta</h2>

    <form method="POST" action="/registrar">
        @csrf
        <input type="text" name="name" placeholder="Tu Nombre" required>
        <input type="email" name="email" placeholder="Correo electrónico" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Registrarse</button>
    </form>

    <br>
    <a href="/login">¿Ya tienes cuenta? Inicia sesión</a>
</body>

</html>