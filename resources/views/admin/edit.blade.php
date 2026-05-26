<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f5f6fa; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .bg-heroku { background-color: #645394; }
        .text-heroku { color: #645394; }
        .btn-heroku { background-color: #645394; color: white; border: none; border-radius: 3px; }
        .btn-heroku:hover { background-color: #4b3e69; color: white; }
        .card-custom { background: white; border: none; border-radius: 4px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); }
        .form-control, .form-select { border-radius: 3px; border: 1px solid #ccc; padding: 8px 12px; }
        .form-control:focus, .form-select:focus { border-color: #645394; box-shadow: 0 0 0 0.2rem rgba(100, 83, 148, 0.15); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-heroku shadow-sm mb-4 py-3">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold">Modificar Usuario</span>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm fw-bold text-heroku px-3">Volver al Panel</a>
        </div>
    </nav>

    <main class="container">
        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">{{ $errors->first() }}</div>
        @endif

        <div class="card card-custom p-4 mb-4">
            <h5 class="mb-4 text-heroku fw-bold">Actualizando datos de: {{ $user->name }}</h5>

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Nombres</label>
                        <input type="text" name="name" class="form-control" required value="{{ $user->name }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" class="form-control" required value="{{ $user->apellido_paterno }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Apellido Materno</label>
                        <input type="text" name="apellido_materno" class="form-control" value="{{ $user->apellido_materno }}">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Carnet (CI)</label>
                        <input type="text" name="ci" class="form-control" required value="{{ $user->ci }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Usuario (Login)</label>
                        <input type="text" name="email" class="form-control" required value="{{ $user->email }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Contraseña (Opcional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Dejar en blanco para no cambiar">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Rol Asignado</label>
                        <select name="role" class="form-select">
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Usuario Regular</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrador</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-heroku fw-bold px-5 shadow-sm">Actualizar Datos</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
