
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="text-center mb-4">
                <h1 class="h3 fw-bold text-primary">Mi Sistema</h1>
                <p class="text-secondary">Accede a tu cuenta</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 mb-4">Iniciar sesión</h2>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input id="email" name="email" type="email"
                                class="form-control" value="{{ old('email') }}"
                                autocomplete="email" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input id="password" name="password" type="password"
                                class="form-control" autocomplete="current-password"
                                required>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox"
                                name="remember" id="remember" value="1">
                            <label class="form-check-label" for="remember">
                                Recordarme
                            </label>
                        </div>

                        <button class="btn btn-primary w-100" type="submit">
                            Entrar
                        </button>
                    </form>

                    <p class="text-center small mt-4 mb-0">
                        ¿No tienes cuenta?
                        <a href="{{ route('register') }}">Registrarse</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
