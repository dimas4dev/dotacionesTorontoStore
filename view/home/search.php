<?php
$title = 'Búsqueda - Dotaciones Toronto';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/home/css/home.css" rel="stylesheet">

<div class="container">
    <!-- Búsqueda -->
    <div class="search-section">
        <div class="search-form">
            <form action="index.php" method="GET" class="d-flex">
                <input type="hidden" name="controller" value="home">
                <input type="text" name="busqueda" class="form-control" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div class="products-section">
        <h2 class="products-title">
            <i class="fas fa-search"></i> Resultados para: "<?php echo htmlspecialchars($searchTerm); ?>"
        </h2>
        
        <?php if (empty($productos)): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h4>No se encontraron productos</h4>
                <p>Intenta con otros términos de búsqueda.</p>
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Volver al Inicio
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($productos as $producto): ?>
                    <div class="col-4">
                        <div class="product-card">
                            <?php if (!empty($producto['imagen'])): ?>
                                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" class="product-image" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <?php else: ?>
                                <div class="product-image-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="product-content">
                                <h5 class="product-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                <p class="product-description"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 100)) . '...'; ?></p>
                                
                                <div class="product-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="product-price">$<?php echo number_format($producto['precio'], 2); ?></span>
                                        <span class="product-stock <?php echo $producto['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                                            <?php echo $producto['stock'] > 0 ? 'En Stock' : 'Agotado'; ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($producto['stock'] > 0): ?>
                                        <div class="product-actions">
                                            <a href="index.php?controller=cliente" class="btn btn-primary">
                                                <i class="fas fa-shopping-cart"></i> Ver en Tienda
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
