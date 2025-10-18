<?php
class HomeController {
    private $productoModel;
    
    public function __construct() {
        $this->productoModel = new Producto();
    }
    
    public function index() {
        $productos = $this->productoModel->getFeatured();
        $stats = $this->getStats();
        
        include VIEW_PATH . '/home/home.php';
    }
    
    public function search($term) {
        $productos = $this->productoModel->search($term);
        $searchTerm = $term;
        
        include VIEW_PATH . '/home/search.php';
    }
    
    private function getStats() {
        $stats = [];
        $stats['total_productos'] = $this->productoModel->count();
        $stats['productos_stock'] = $this->productoModel->countInStock();
        
        return $stats;
    }
}
?>
