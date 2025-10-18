<?php
$title = 'Iniciar Sesión - Dotaciones Toronto';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/login/css/auth.css" rel="stylesheet">

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-sign-in-alt auth-icon"></i>
            <h2 class="auth-title">Iniciar Sesión</h2>
            <p class="auth-subtitle">Accede a tu cuenta</p>
        </div>

        <div class="auth-body">
            <?php if (isset($error) && $error): ?>
                <div class="auth-alert auth-alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success) && $success): ?>
                <div class="auth-alert auth-alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> Contraseña
                    </label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary auth-submit">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </button>
            </form>

            <hr class="auth-divider">

            <div class="auth-links">
                <p>¿No tienes cuenta?</p>
                <a href="index.php?controller=auth&action=register" class="auth-link">
                    <i class="fas fa-user-plus"></i> Registrarse
                </a>
            </div>

            <hr class="auth-divider">

            <div class="test-users">
                <h6>Usuarios de Prueba</h6>
                <div class="test-users-info">
                    <strong>Admin:</strong> admin@dotacionestoronto.com / admin123<br>
                    <strong>Cliente:</strong> juan.perez@email.com / password123
                </div>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
