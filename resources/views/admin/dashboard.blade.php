<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrador</title>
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
        .badge-heroku { background-color: #645394; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-heroku shadow-sm mb-4 py-3">
        <div class="container">
            <span class="navbar-brand mb-0 h1 fw-bold">Panel de Administración</span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-light btn-sm fw-bold text-heroku px-3">Cerrar Sesión</button>
            </form>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">{{ $errors->first() }}</div>
        @endif

        <div class="card card-custom p-4 mb-4">
            <h5 class="mb-4 text-heroku fw-bold">Registrar Nuevo Usuario</h5>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Nombres</label>
                        <input type="text" name="name" class="form-control" required placeholder="Ej: Omar">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-secondary">Apellido Materno</label>
                        <input type="text" name="apellido_materno" class="form-control">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Carnet de Identidad (CI)</label>
                        <input type="text" name="ci" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Nombre de Usuario (Login)</label>
                        <input type="text" name="email" class="form-control" required placeholder="Ej: omarqm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Contraseña</label>
                        <input type="password" name="password" class="form-control" required placeholder="Mínimo 4 caracteres">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-secondary">Rol Asignado</label>
                        <select name="role" class="form-select">
                            <option value="user">Usuario Regular</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-heroku fw-bold px-5 shadow-sm">Crear Usuario</button>
                </div>
            </form>
        </div>

        <div class="card card-custom overflow-hidden mb-5">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-secondary py-3">CI</th>
                            <th class="text-secondary py-3">Nombre Completo</th>
                            <th class="text-secondary py-3">Nombre de Usuario</th>
                            <th class="text-secondary py-3">Rol</th>
                            <th class="text-center text-secondary py-3 pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">{{ $u->ci }}</td>
                            <td>{{ $u->name }} {{ $u->apellido_paterno }} {{ $u->apellido_materno }}</td>
                            <td><code class="text-heroku fw-semibold">{{ $u->email }}</code></td>
                            <td>
                                @if($u->role == 'admin')
                                    <span class="badge badge-heroku px-2 py-1">ADMIN</span>
                                @else
                                    <span class="badge bg-secondary px-2 py-1">USER</span>
                                @endif
                            </td>
                            <td class="text-center pe-4">
                                <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-outline-primary px-3 me-1">Editar</a>
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3" onclick="return confirm('¿Estás seguro de eliminar a este usuario?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
