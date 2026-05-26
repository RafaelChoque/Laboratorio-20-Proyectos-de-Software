<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #645394;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        .profile-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .profile-card {
            background-color: white;
            width: 100%;
            max-width: 460px;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .profile-title {
            color: #555;
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        .text-heroku {
            color: #645394;
        }
        .data-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #777;
            font-weight: 600;
            margin-bottom: 2px;
            letter-spacing: 0.5px;
        }
        .data-value {
            font-size: 16px;
            color: #333;
            font-weight: 500;
            margin-bottom: 20px;
        }
        .badge-user {
            background-color: #645394;
            color: white;
            font-size: 13px;
            padding: 6px 16px;
            border-radius: 3px;
            font-weight: 600;
        }
        .btn-heroku-outline {
            color: #645394;
            border: 1px solid #645394;
            background-color: transparent;
        }
        .btn-heroku-outline:hover {
            color: white;
            background-color: #645394;
        }
    </style>
</head>
<body>
    <div class="profile-wrapper">
        <div class="profile-card">

            <div class="text-center mb-4">
                <h2 class="profile-title">Perfil de Cuenta</h2>
                <p class="text-muted small">Información de la sesión activa</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 text-center small mb-4">{{ $errors->first() }}</div>
            @endif

            <div class="border-top pt-4">
                <div class="data-label">Nombre Completo</div>
                <div class="data-value">{{ $user->name }} {{ $user->apellido_paterno }} {{ $user->apellido_materno }}</div>

                <div class="row">
                    <div class="col-6">
                        <div class="data-label">Carnet de Identidad</div>
                        <div class="data-value">{{ $user->ci }}</div>
                    </div>
                    <div class="col-6">
                        <div class="data-label">Nombre de Usuario</div>
                        <div class="data-value text-heroku fw-bold">{{ $user->email }}</div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="data-label mb-2">Rol del Sistema</div>
                    <span class="badge badge-user">{{ strtoupper($user->role) }}</span>
                </div>
            </div>

            <div class="mt-4">
                @if($user->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-heroku-outline w-100 py-2 mb-2 fw-bold">Volver al Panel Admin</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 py-2">Cerrar Sesión</button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>
