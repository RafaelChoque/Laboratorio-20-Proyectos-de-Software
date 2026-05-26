<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rafael Choque Pacajes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #645394;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .brand-logo {
            color: white;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-bottom: 25px;
            text-align: center;
            text-transform: uppercase;
        }
        .login-card {
            background-color: white;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .login-title {
            text-align: center;
            color: #555;
            font-size: 20px;
            margin-bottom: 25px;
            font-weight: 400;
        }
        .form-label {
            font-size: 13px;
            color: #666;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .form-control {
            border-radius: 3px;
            border: 1px solid #ccc;
            padding: 10px 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .form-control:focus {
            border-color: #645394;
            box-shadow: 0 0 0 0.2rem rgba(100, 83, 148, 0.25);
        }
        .btn-heroku {
            background-color: #645394;
            color: white;
            border-radius: 3px;
            padding: 10px;
            font-weight: 600;
            font-size: 15px;
            border: none;
            transition: background-color 0.2s;
        }
        .btn-heroku:hover {
            background-color: #4b3e69;
            color: white;
        }
        .icon-placeholder {
            display: inline-block;
            width: 45px;
            height: 45px;
            border: 3px solid white;
            border-radius: 8px;
            margin-bottom: 15px;
            position: relative;
        }
        .icon-placeholder::after {
            content: "R";
            color: white;
            font-size: 24px;
            font-weight: bold;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
    </style>
</head>
<body>
    <div class="login-wrapper">

        <div class="brand-logo">
            <div class="icon-placeholder"></div>
            <br>
            Rafael Choque Pacajes
        </div>

        <div class="login-card">
            <h2 class="login-title">Inicia sesión en tu cuenta</h2>

            @if($errors->any())
                <div class="alert alert-danger py-2 text-center small">{{ $errors->first() }}</div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div>
                    <label class="form-label">Nombre de Usuario</label>
                    <input type="text" name="email" class="form-control" required placeholder="Ej: omarqm" autocomplete="off" autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-heroku w-100">Iniciar Sesión</button>
            </form>
        </div>

    </div>
</body>
</html>
