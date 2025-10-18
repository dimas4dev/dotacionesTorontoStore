<?php
class ClienteController {
    private $productoModel;
    private $usuarioModel;
    private $db;
    
    public function __construct() {
        $this->productoModel = new Producto();
        $this->usuarioModel = new Usuario();
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function index() {
        $productos = $this->productoModel->getInStock();
        $usuario = $this->usuarioModel->findById($_SESSION['user_id']);
        $historial = $this->getHistorialCompras();
        
        include VIEW_PATH . '/cliente/cliente.php';
    }
    
    public function profile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'email' => $_POST['email'] ?? '',
                'direccion' => $_POST['direccion'] ?? '',
                'telefono' => $_POST['telefono'] ?? '',
                'clave' => $_POST['password'] ?? ''
            ];
            
            if ($this->usuarioModel->update($_SESSION['user_id'], $data)) {
                $_SESSION['success'] = 'Perfil actualizado exitosamente';
                $_SESSION['user_name'] = $data['nombre'];
                $_SESSION['user_email'] = $data['email'];
            } else {
                $_SESSION['error'] = 'Error al actualizar el perfil';
            }
            
            header('Location: index.php?controller=cliente');
            exit;
        }
        
        $usuario = $this->usuarioModel->findById($_SESSION['user_id']);
        include VIEW_PATH . '/cliente/profile.php';
    }
    
    public function addToCart() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $producto_id = $_POST['producto_id'] ?? 0;
            $cantidad = $_POST['cantidad'] ?? 1;
            
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            if (isset($_SESSION['cart'][$producto_id])) {
                $_SESSION['cart'][$producto_id] += $cantidad;
            } else {
                $_SESSION['cart'][$producto_id] = $cantidad;
            }
            
            $_SESSION['success'] = 'Producto agregado al carrito';
        }
        
        header('Location: index.php?controller=cliente');
        exit;
    }
    
    public function removeFromCart() {
        $producto_id = $_GET['id'] ?? 0;
        
        if (isset($_SESSION['cart'][$producto_id])) {
            unset($_SESSION['cart'][$producto_id]);
            $_SESSION['success'] = 'Producto eliminado del carrito';
        }
        
        header('Location: index.php?controller=cliente');
        exit;
    }
    
    public function checkout() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
            $this->db->beginTransaction();
            
            try {
                // Crear venta
                $stmt = $this->db->prepare("INSERT INTO venta (usuario_id, total) VALUES (?, ?)");
                $total = $this->calculateCartTotal();
                $stmt->execute([$_SESSION['user_id'], $total]);
                $venta_id = $this->db->lastInsertId();
                
                // Crear detalles de venta
                foreach ($_SESSION['cart'] as $producto_id => $cantidad) {
                    $producto = $this->productoModel->findById($producto_id);
                    $precio = $producto['precio'];
                    
                    $stmt = $this->db->prepare("
                        INSERT INTO detalle_venta (venta_id, producto_id, cantidad, precio) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$venta_id, $producto_id, $cantidad, $precio]);
                    
                    // Actualizar stock
                    $this->productoModel->updateStock($producto_id, $cantidad);
                }
                
                $this->db->commit();
                unset($_SESSION['cart']);
                $_SESSION['success'] = 'Compra realizada exitosamente';
                
            } catch (Exception $e) {
                $this->db->rollBack();
                $_SESSION['error'] = 'Error al procesar la compra';
            }
        }
        
        header('Location: index.php?controller=cliente');
        exit;
    }
    
    private function getHistorialCompras() {
        $stmt = $this->db->prepare("
            SELECT v.*, 
                   GROUP_CONCAT(p.nombre SEPARATOR ', ') as productos,
                   GROUP_CONCAT(dv.cantidad SEPARATOR ', ') as cantidades
            FROM venta v
            JOIN detalle_venta dv ON v.id = dv.venta_id
            JOIN producto p ON dv.producto_id = p.id
            WHERE v.usuario_id = ?
            GROUP BY v.id
            ORDER BY v.fecha DESC
            LIMIT 10
        ");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetchAll();
    }
    
    private function calculateCartTotal() {
        $total = 0;
        foreach ($_SESSION['cart'] ?? [] as $producto_id => $cantidad) {
            $producto = $this->productoModel->findById($producto_id);
            $total += $producto['precio'] * $cantidad;
        }
        return $total;
    }
}
?>
