<?php
$title = ($producto ?? null) ? 'Editar Producto' : 'Nuevo Producto';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/admin/css/admin.css" rel="stylesheet">

<div class="admin-dashboard">
    <div class="container">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-<?php echo ($producto ?? null) ? 'edit' : 'plus'; ?>"></i> <?php echo ($producto ?? null) ? 'Editar Producto' : 'Nuevo Producto'; ?></h1>
                    <p><?php echo ($producto ?? null) ? 'Modifica la información del producto' : 'Agrega un nuevo producto a la tienda'; ?></p>
                </div>
                <div class="d-flex">
                    <a href="index.php?controller=producto" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a Productos
                    </a>
                </div>
            </div>
        </div>

        <div class="admin-form-container">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <?php if (isset($producto)): ?>
                    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                <?php endif; ?>

                <div class="admin-form-row">
                    <div class="form-group">
                        <label for="nombre" class="form-label">
                            <i class="fas fa-tag"></i> Nombre del Producto *
                        </label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?php echo htmlspecialchars($producto['nombre'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="precio" class="form-label">
                            <i class="fas fa-dollar-sign"></i> Precio *
                        </label>
                        <input type="number" class="form-control" id="precio" name="precio" 
                               step="0.01" min="0" value="<?php echo $producto['precio'] ?? ''; ?>" required>
                    </div>
                </div>

                <div class="admin-form-row">
                    <div class="form-group">
                        <label for="stock" class="form-label">
                            <i class="fas fa-boxes"></i> Stock *
                        </label>
                        <input type="number" class="form-control" id="stock" name="stock" 
                               min="0" value="<?php echo $producto['stock'] ?? ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="imagen" class="form-label">
                            <i class="fas fa-image"></i> URL de Imagen
                        </label>
                        <input type="url" class="form-control" id="imagen" name="imagen" 
                               value="<?php echo htmlspecialchars($producto['imagen'] ?? ''); ?>" 
                               placeholder="https://ejemplo.com/imagen.jpg">
                    </div>
                </div>

                <div class="admin-form-full">
                    <div class="form-group">
                        <label for="descripcion" class="form-label">
                            <i class="fas fa-align-left"></i> Descripción *
                        </label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?></textarea>
                    </div>
                </div>

                <div class="admin-form-actions">
                    <a href="index.php?controller=producto" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> 
                        <?php echo ($producto ?? null) ? 'Actualizar Producto' : 'Crear Producto'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
