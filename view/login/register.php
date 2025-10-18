<?php
$title = 'Registrarse - Dotaciones Toronto';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/login/css/auth.css" rel="stylesheet">

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <i class="fas fa-user-plus auth-icon"></i>
            <h2 class="auth-title">Crear Cuenta</h2>
            <p class="auth-subtitle">Únete a Dotaciones Toronto</p>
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
                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="nombre" class="form-label">
                                <i class="fas fa-user"></i> Nombre Completo *
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i> Email *
                            </label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock"></i> Contraseña *
                            </label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-group">
                            <label for="telefono" class="form-label">
                                <i class="fas fa-phone"></i> Teléfono
                            </label>
                            <input type="tel" class="form-control" id="telefono" name="telefono">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion" class="form-label">
                        <i class="fas fa-map-marker-alt"></i> Dirección
                    </label>
                    <textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea>
                </div>

                <button type="submit" class="btn btn-primary auth-submit">
                    <i class="fas fa-user-plus"></i> Crear Cuenta
                </button>
            </form>

            <hr class="auth-divider">

            <div class="auth-links">
                <p>¿Ya tienes cuenta?</p>
                <a href="index.php?controller=auth&action=login" class="auth-link">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
