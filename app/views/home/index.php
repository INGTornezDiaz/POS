<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Punto de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/login_style.css">
</head>
<body>
    <div class="welcome">
        <h1>Bienvenido</h1>
    </div>

    <div class="login-wrapper">
        <div class="login-header">
            <div class="login-icon"><i class="bi bi-box-arrow-in-right"></i></div>
            <h2>Iniciar Sesión</h2>
            <p class="login-subtitle">Ingresa tus credenciales para continuar</p>
        </div>
        <?php if (!empty($_SESSION['login_error'])): ?>
            <div class="alert alert-danger py-2 mb-3" role="alert">
                <?= htmlspecialchars($_SESSION['login_error']) ?>
            </div>
        <?php endif; ?>
        <form action="<?= BASE_URL ?>/login" method="POST" class="login-form">
            <?= csrf_field() ?>
            <div class="form-group-custom">
                <label for="username">Usuario</label>
                <div class="input-group input-group-custom">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Ej: admin" required>
                </div>
            </div>
            <div class="form-group-custom">
                <label for="password">Contraseña</label>
                <div class="input-group input-group-custom">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    <button type="button" class="btn btn-password-toggle" id="togglePassword" aria-label="Mostrar u ocultar contraseña" title="Mostrar contraseña">
                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                    </button>
                </div>
            </div>
            <div class="form-footer">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>/public/js/Script_login.js"></script>
</body>
</html>