<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <title>Iniciar sesión | Hotel Vista Mar</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="hvm-login-bg">
    <main class="container px-3">
        <div class="row justify-content-center align-items-center min-vh-100 py-4">
            <div class="col-12 col-lg-10 col-xl-9">
                <div class="row g-0 hvm-login mx-auto">
                    <div class="col-md-6 hvm-login-arte d-flex flex-column justify-content-between">
                        <div>
                            <span class="hvm-logo"><i class="bi bi-buildings"></i></span>
                            <h1 class="h3 fw-bold mt-4 mb-1">HOTEL VISTA MAR</h1>
                            <p class="mb-0" style="color: #e5e7eb; text-shadow: 0 1px 6px rgba(0, 0, 0, .5);">
                                Sistema de reservaciones y facturación
                            </p>
                        </div>
                        <ul class="list-unstyled mt-4 mb-0">
                            <li><i class="bi bi-circle-fill"></i> Control de habitaciones y tarifas</li>
                            <li><i class="bi bi-circle-fill"></i> Reservaciones sin traslapes</li>
                            <li><i class="bi bi-circle-fill"></i> Facturación con CAI, RTN e ISV</li>
                        </ul>
                    </div>

                    <div class="col-md-6 hvm-login-form d-flex flex-column justify-content-center">
                        <h2 class="h5 fw-bold mb-1">Bienvenido</h2>
                        <p class="text-muted small mb-4">Ingrese sus credenciales de acceso</p>

                        <form method="POST" action="{{ url('/login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">Usuario</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" id="username" name="username" maxlength="50"
                                           class="form-control @error('username') is-invalid @enderror"
                                           value="{{ old('username') }}" autocomplete="username" required autofocus>
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Contraseña</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" id="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           autocomplete="current-password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="verClave"
                                            title="Mostrar u ocultar la contraseña">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill fw-semibold">
                                <i class="bi bi-box-arrow-in-right"></i> Ingresar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.getElementById('verClave').addEventListener('click', function () {
            const campo = document.getElementById('password');
            const mostrar = campo.type === 'password';
            campo.type = mostrar ? 'text' : 'password';
            this.querySelector('i').className = mostrar ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    </script>
</body>
</html>
