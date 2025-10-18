<?php
class AdminController {
    private $usuarioModel;
    private $productoModel;
    private $db;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->productoModel = new Producto();
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function index() {
        // Obtener estadísticas
        $stats = $this->getStats();
        $productos = $this->productoModel->getAll();
        $usuarios = $this->usuarioModel->getAll();
        $ventas = $this->getVentas();
        $mensajes = $this->getMensajes();
        
        include VIEW_PATH . '/admin/admin.php';
    }
    
    private function getStats() {
        $stats = [];
        
        // Total de usuarios
        $stats['total_usuarios'] = $this->usuarioModel->count();
        $stats['total_clientes'] = $this->usuarioModel->countByRole('cliente');
        $stats['total_administradores'] = $this->usuarioModel->countByRole('administrador');
        
        // Total de productos
        $stats['total_productos'] = $this->productoModel->count();
        $stats['productos_stock'] = $this->productoModel->countInStock();
        
        // Ventas del mes
        $stmt = $this->db->query("
            SELECT COUNT(*) as total, COALESCE(SUM(total), 0) as ingresos 
            FROM venta 
            WHERE MONTH(fecha) = MONTH(CURRENT_DATE()) 
            AND YEAR(fecha) = YEAR(CURRENT_DATE())
        ");
        $ventas_mes = $stmt->fetch();
        $stats['ventas_mes'] = $ventas_mes['total'];
        $stats['ingresos_mes'] = $ventas_mes['ingresos'];
        
        // Productos con stock bajo
        $stats['stock_bajo'] = count($this->productoModel->getLowStock());
        
        return $stats;
    }
    
    private function getVentas() {
        $stmt = $this->db->query("
            SELECT v.*, u.nombre as cliente_nombre 
            FROM venta v 
            JOIN usuarios u ON v.usuario_id = u.id 
            ORDER BY v.fecha DESC 
            LIMIT 10
        ");
        return $stmt->fetchAll();
    }
    
    private function getMensajes() {
        $stmt = $this->db->query("
            SELECT * FROM mensajes_contacto 
            ORDER BY fecha DESC 
            LIMIT 10
        ");
        return $stmt->fetchAll();
    }
}
?>
