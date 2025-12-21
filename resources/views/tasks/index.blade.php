<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tareas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; padding-top: 50px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-add { background-color: #0d6efd; color: white; border-radius: 0 5px 5px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4">📝 Mis Tareas</h3>
                        
                        <form action="{{ route('tasks.store') }}" method="POST" class="mb-4">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="title" class="form-control" placeholder="¿Qué hay que hacer?" required autofocus>
                                <button type="submit" class="btn btn-add">Agregar</button>
                            </div>
                        </form>

                        <ul class="list-group list-group-flush">
                            @forelse ($tasks as $task)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $task->title }}</span>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </li>
                            @empty
                                <p class="text-center text-muted">No hay tareas aún. ¡Escribe una arriba!</p>
                            @endforelse
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="text-decoration-none">← Volver al Inicio</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>