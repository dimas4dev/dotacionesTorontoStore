<?php
$title = 'Gestión de Productos - Dotaciones Toronto';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/admin/css/admin.css" rel="stylesheet">

<div class="admin-dashboard">
    <div class="container">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-box"></i> Gestión de Productos</h1>
                    <p>Administra todos los productos de la tienda</p>
                </div>
                <div class="d-flex">
                    <a href="index.php?controller=producto&action=create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Producto
                    </a>
                    <a href="index.php?controller=admin" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver al Panel
                    </a>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($productos)): ?>
            <div class="admin-table-container">
                <div class="text-center" style="padding: 3rem;">
                    <i class="fas fa-box-open" style="font-size: 5rem; color: #6c757d; margin-bottom: 1rem;"></i>
                    <h4 style="color: #6c757d;">No hay productos registrados</h4>
                    <p style="color: #6c757d;">Comienza agregando tu primer producto.</p>
                    <a href="index.php?controller=producto&action=create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Agregar Primer Producto
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="admin-table-container">
                <div class="admin-table-header">
                    <h3 class="admin-table-title"><i class="fas fa-box"></i> Lista de Productos</h3>
                </div>
                <div class="admin-table-body">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Imagen</th>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($producto['imagen'])): ?>
                                            <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                        <?php else: ?>
                                            <div style="width: 50px; height: 50px; background: #f8f9fa; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-image" style="color: #6c757d;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
                                            <br><small style="color: #6c757d;"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 50)) . '...'; ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-size: 1.1rem; font-weight: bold; color: var(--primary-color);">$<?php echo number_format($producto['precio'], 2); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $producto['stock'] > 10 ? 'badge-success' : ($producto['stock'] > 0 ? 'badge-warning' : 'badge-danger'); ?>">
                                            <?php echo $producto['stock']; ?> unidades
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $producto['stock'] > 0 ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo $producto['stock'] > 0 ? 'En Stock' : 'Agotado'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small style="color: #6c757d;"><?php echo date('d/m/Y', strtotime($producto['fecha_creacion'])); ?></small>
                                    </td>
                                    <td class="admin-table-actions-cell">
                                        <a href="index.php?controller=producto&action=edit&id=<?php echo $producto['id']; ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="index.php?controller=producto&action=delete&id=<?php echo $producto['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
