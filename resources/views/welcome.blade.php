
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel 11 con Bootstrap</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">Mi aplicación</a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="card shadow">
            <div class="card-body">
                <h1 class="text-primary">Laravel 11 + Bootstrap 5</h1>
                <p class="lead">¡Tu proyecto está funcionando!</p>
                <button class="btn btn-success" type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#miModal">
                    Abrir ventana
                </button>
            </div>
        </div>
    </main>

    <div class="modal fade" id="miModal" tabindex="-1"
         aria-labelledby="tituloModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModal">Bienvenido</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    Bootstrap funciona correctamente.
                </div>
            </div>
        </div>
    </div>
</body>
</html>
