<?php
$title = 'Tienda - Dotaciones Toronto';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/cliente/css/cliente.css" rel="stylesheet">

<div class="client-dashboard">
    <div class="container">
        <div class="client-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-shopping-cart"></i> Tienda</h1>
                    <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                </div>
                <div class="d-flex">
                    <a href="index.php?controller=cliente&action=profile" class="btn btn-outline-primary">
                        <i class="fas fa-user"></i> Mi Perfil
                    </a>
                    <a href="index.php?controller=auth&action=logout" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>

        <!-- Búsqueda y Filtros -->
        <div class="client-products">
            <div class="client-products-header">
                <h2 class="client-products-title">Productos Disponibles</h2>
                <div class="client-products-search">
                    <form action="index.php" method="GET" class="d-flex">
                        <input type="hidden" name="controller" value="home">
                        <input type="text" name="busqueda" class="client-search-input" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($_GET['busqueda'] ?? ''); ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </form>
                </div>
            </div>

            <div class="client-product-grid">
                <?php if (empty($productos)): ?>
                    <div class="text-center" style="grid-column: 1 / -1; padding: 3rem;">
                        <i class="fas fa-box-open" style="font-size: 5rem; color: #6c757d; margin-bottom: 1rem;"></i>
                        <h4 style="color: #6c757d;">No hay productos disponibles</h4>
                        <p style="color: #6c757d;">Pronto tendremos nuevos productos para ti.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($productos as $producto): ?>
                        <div class="client-product-card">
                            <?php if (!empty($producto['imagen'])): ?>
                                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" class="client-product-image" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <?php else: ?>
                                <div class="client-product-image-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="client-product-content">
                                <h5 class="client-product-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                <p class="client-product-description"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 100)) . '...'; ?></p>
                                
                                <div class="client-product-price">$<?php echo number_format($producto['precio'], 2); ?></div>
                                <div class="client-product-stock <?php echo $producto['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                                    <?php echo $producto['stock'] > 0 ? 'En Stock' : 'Agotado'; ?>
                                </div>
                                
                                <?php if ($producto['stock'] > 0): ?>
                                    <form method="POST" action="index.php?controller=cliente&action=addToCart">
                                        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                        <div class="client-product-actions">
                                            <input type="number" name="cantidad" class="form-control" value="1" min="1" max="<?php echo $producto['stock']; ?>" style="flex: 1;">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-cart-plus"></i> Agregar
                                            </button>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <div class="client-product-actions">
                                        <button class="btn btn-secondary w-100" disabled>
                                            <i class="fas fa-times"></i> Agotado
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Carrito de Compras -->
        <div class="client-cart">
            <div class="client-cart-header">
                <h3 class="client-cart-title"><i class="fas fa-shopping-cart"></i> Carrito de Compras</h3>
                <?php if (!empty($_SESSION['cart'])): ?>
                    <span class="client-cart-count"><?php echo count($_SESSION['cart']); ?> items</span>
                <?php endif; ?>
            </div>
            
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="text-center" style="padding: 3rem;">
                    <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #6c757d; margin-bottom: 1rem;"></i>
                    <p style="color: #6c757d;">Tu carrito está vacío</p>
                </div>
            <?php else: ?>
                <div class="client-cart-items">
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $producto_id => $cantidad):
                        $producto = $this->productoModel->findById($producto_id);
                        $subtotal = $producto['precio'] * $cantidad;
                        $total += $subtotal;
                    ?>
                        <div class="client-cart-item">
                            <?php if (!empty($producto['imagen'])): ?>
                                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" class="client-cart-item-image" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <?php else: ?>
                                <div class="client-cart-item-image-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="client-cart-item-details">
                                <div class="client-cart-item-name"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                                <div class="client-cart-item-price">$<?php echo number_format($subtotal, 2); ?></div>
                            </div>
                            
                            <div class="client-cart-item-quantity">
                                <button class="client-cart-quantity-btn" onclick="updateQuantity(<?php echo $producto_id; ?>, -1)">-</button>
                                <input type="number" class="client-cart-quantity-input" value="<?php echo $cantidad; ?>" min="1" max="<?php echo $producto['stock']; ?>" onchange="updateQuantity(<?php echo $producto_id; ?>, this.value)">
                                <button class="client-cart-quantity-btn" onclick="updateQuantity(<?php echo $producto_id; ?>, 1)">+</button>
                            </div>
                            
                            <button class="client-cart-item-remove" onclick="removeFromCart(<?php echo $producto_id; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="client-cart-total">
                    <div class="client-cart-total-label">Total:</div>
                    <div class="client-cart-total-amount">$<?php echo number_format($total, 2); ?></div>
                </div>
                
                <div class="client-cart-actions">
                    <form method="POST" action="index.php?controller=cliente&action=checkout">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-credit-card"></i> Proceder al Pago
                        </button>
                    </form>
                    <a href="index.php?controller=cliente&action=clearCart" class="btn btn-outline-danger">
                        <i class="fas fa-trash"></i> Limpiar Carrito
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Historial de Compras -->
        <?php if (!empty($historial)): ?>
            <div class="client-orders">
                <div class="client-orders-header">
                    <h3 class="client-orders-title"><i class="fas fa-history"></i> Historial de Compras</h3>
                </div>
                <div class="client-orders-body">
                    <?php foreach (array_slice($historial, 0, 3) as $compra): ?>
                        <div class="client-order-item">
                            <div class="client-order-header">
                                <div>
                                    <div class="client-order-number">Compra #<?php echo $compra['id']; ?></div>
                                    <div class="client-order-date"><?php echo date('d/m/Y', strtotime($compra['fecha'])); ?></div>
                                </div>
                                <div class="client-order-total">$<?php echo number_format($compra['total'], 2); ?></div>
                            </div>
                            <div class="client-order-products"><?php echo htmlspecialchars($compra['productos']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
