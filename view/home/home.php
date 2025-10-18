<?php
$title = 'Dotaciones Toronto - Inicio';
include VIEW_PATH . '/layouts/header.php';
?>
<link href="view/home/css/home.css" rel="stylesheet">

<div class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-6">
                <h1>Bienvenido a Dotaciones Toronto</h1>
                <p>Descubre la mejor tecnología y productos de calidad para tu hogar y oficina.</p>
                <div class="d-flex">
                    <a href="index.php?controller=cliente" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart"></i> Comenzar a Comprar
                    </a>
                    <a href="#productos" class="btn btn-secondary btn-lg">
                        <i class="fas fa-eye"></i> Ver Productos
                    </a>
                </div>
            </div>
            <div class="col-6 text-center">
                <i class="fas fa-laptop-code" style="font-size: 8rem; opacity: 0.8;"></i>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Estadísticas -->
    <div class="row">
        <div class="col-4">
            <div class="stats-card">
                <i class="fas fa-box"></i>
                <h3><?php echo $stats['total_productos']; ?></h3>
                <p>Productos Disponibles</p>
            </div>
        </div>
        <div class="col-4">
            <div class="stats-card">
                <i class="fas fa-check-circle"></i>
                <h3><?php echo $stats['productos_stock']; ?></h3>
                <p>En Stock</p>
            </div>
        </div>
        <div class="col-4">
            <div class="stats-card">
                <i class="fas fa-star"></i>
                <h3>4.9</h3>
                <p>Calificación Promedio</p>
            </div>
        </div>
    </div>

    <!-- Búsqueda -->
    <div class="search-section">
        <form action="index.php" method="GET" class="search-form">
            <input type="hidden" name="controller" value="home">
            <input type="text" name="busqueda" class="form-control" placeholder="Buscar productos..." value="<?php echo htmlspecialchars($_GET['busqueda'] ?? ''); ?>">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Buscar
            </button>
        </form>
    </div>

    <!-- Productos Destacados -->
    <section class="products-section" id="productos">
        <h2 class="products-title">
            <i class="fas fa-star"></i> Productos Destacados
        </h2>
        
        <?php if (empty($productos)): ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h4>No hay productos disponibles</h4>
                <p>Pronto tendremos nuevos productos para ti.</p>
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
    </section>
</div>

<?php include VIEW_PATH . '/layouts/footer.php'; ?>
