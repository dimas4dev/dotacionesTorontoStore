<?php
$title = 'Panel de Administración - Dotaciones Toronto';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/admin/css/admin.css" rel="stylesheet">

<div class="admin-dashboard">
    <div class="container">
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-tachometer-alt"></i> Panel de Administración</h1>
                    <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                </div>
                <div class="d-flex">
                    <a href="index.php?controller=producto" class="btn btn-primary">
                        <i class="fas fa-box"></i> Gestionar Productos
                    </a>
                    <a href="index.php?controller=auth&action=logout" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="admin-stats">
            <div class="admin-stat-card success">
                <i class="fas fa-users admin-stat-icon"></i>
                <div class="admin-stat-number"><?php echo $stats['total_usuarios']; ?></div>
                <p class="admin-stat-label">Total Usuarios</p>
            </div>
            <div class="admin-stat-card info">
                <i class="fas fa-box admin-stat-icon"></i>
                <div class="admin-stat-number"><?php echo $stats['total_productos']; ?></div>
                <p class="admin-stat-label">Productos</p>
            </div>
            <div class="admin-stat-card warning">
                <i class="fas fa-shopping-cart admin-stat-icon"></i>
                <div class="admin-stat-number"><?php echo $stats['ventas_mes']; ?></div>
                <p class="admin-stat-label">Ventas del Mes</p>
            </div>
            <div class="admin-stat-card">
                <i class="fas fa-dollar-sign admin-stat-icon"></i>
                <div class="admin-stat-number">$<?php echo number_format($stats['ingresos_mes'], 2); ?></div>
                <p class="admin-stat-label">Ingresos del Mes</p>
            </div>
        </div>

        <div class="row">
            <!-- Productos Recientes -->
            <div class="col-8">
                <div class="admin-table-container">
                    <div class="admin-table-header">
                        <h3 class="admin-table-title"><i class="fas fa-box"></i> Productos Recientes</h3>
                        <div class="admin-table-actions">
                            <a href="index.php?controller=producto" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Nuevo Producto
                            </a>
                        </div>
                    </div>
                    <div class="admin-table-body">
                        <?php if (empty($productos)): ?>
                            <div class="text-center" style="padding: 3rem;">
                                <i class="fas fa-box-open" style="font-size: 3rem; color: #6c757d; margin-bottom: 1rem;"></i>
                                <p style="color: #6c757d;">No hay productos registrados</p>
                                <a href="index.php?controller=producto&action=create" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Agregar Primer Producto
                                </a>
                            </div>
                        <?php else: ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Stock</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($productos, 0, 5) as $producto): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php if (!empty($producto['imagen'])): ?>
                                                        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 10px;">
                                                    <?php else: ?>
                                                        <div style="width: 40px; height: 40px; background: #f8f9fa; border-radius: 4px; margin-right: 10px; display: flex; align-items: center; justify-content: center;">
                                                            <i class="fas fa-image" style="color: #6c757d;"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
                                                        <br><small style="color: #6c757d;"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 50)) . '...'; ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                                            <td><?php echo $producto['stock']; ?></td>
                                            <td>
                                                <span class="badge <?php echo $producto['stock'] > 0 ? 'badge-success' : 'badge-danger'; ?>">
                                                    <?php echo $producto['stock'] > 0 ? 'En Stock' : 'Agotado'; ?>
                                                </span>
                                            </td>
                                            <td class="admin-table-actions-cell">
                                                <a href="index.php?controller=producto&action=edit&id=<?php echo $producto['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="index.php?controller=producto&action=delete&id=<?php echo $producto['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Estás seguro?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Ventas Recientes -->
            <div class="col-4">
                <div class="admin-table-container">
                    <div class="admin-table-header">
                        <h3 class="admin-table-title"><i class="fas fa-shopping-cart"></i> Ventas Recientes</h3>
                    </div>
                    <div class="admin-table-body">
                        <?php if (empty($ventas)): ?>
                            <div class="text-center" style="padding: 3rem;">
                                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #6c757d; margin-bottom: 1rem;"></i>
                                <p style="color: #6c757d;">No hay ventas registradas</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($ventas as $venta): ?>
                                <div class="d-flex justify-content-between align-items-center" style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #dee2e6;">
                                    <div>
                                        <strong><?php echo htmlspecialchars($venta['cliente_nombre']); ?></strong>
                                        <br><small style="color: #6c757d;"><?php echo date('d/m/Y H:i', strtotime($venta['fecha'])); ?></small>
                                    </div>
                                    <span class="badge badge-success">$<?php echo number_format($venta['total'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        <!-- Mensajes de Contacto -->
        <div class="row">
            <div class="col-12">
                <div class="admin-table-container">
                    <div class="admin-table-header">
                        <h3 class="admin-table-title"><i class="fas fa-envelope"></i> Mensajes de Contacto</h3>
                    </div>
                    <div class="admin-table-body">
                        <?php if (empty($mensajes)): ?>
                            <div class="text-center" style="padding: 3rem;">
                                <i class="fas fa-envelope" style="font-size: 3rem; color: #6c757d; margin-bottom: 1rem;"></i>
                                <p style="color: #6c757d;">No hay mensajes de contacto</p>
                            </div>
                        <?php else: ?>
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Mensaje</th>
                                        <th>Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mensajes as $mensaje): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($mensaje['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($mensaje['email']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($mensaje['mensaje'], 0, 50)) . '...'; ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($mensaje['fecha'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
