<?php
class ProductoController {
    private $productoModel;
    
    public function __construct() {
        $this->productoModel = new Producto();
    }
    
    public function index() {
        $productos = $this->productoModel->getAll();
        include VIEW_PATH . '/admin/productos.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? 0,
                'stock' => $_POST['stock'] ?? 0,
                'imagen' => $_POST['imagen'] ?? ''
            ];
            
            if ($this->productoModel->create($data)) {
                $_SESSION['success'] = 'Producto creado exitosamente';
                header('Location: index.php?controller=producto');
                exit;
            } else {
                $_SESSION['error'] = 'Error al crear el producto';
            }
        }
        
        include VIEW_PATH . '/admin/producto_form.php';
    }
    
    public function edit($id) {
        $producto = $this->productoModel->findById($id);
        
        if (!$producto) {
            $_SESSION['error'] = 'Producto no encontrado';
            header('Location: index.php?controller=producto');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? 0,
                'stock' => $_POST['stock'] ?? 0,
                'imagen' => $_POST['imagen'] ?? ''
            ];
            
            if ($this->productoModel->update($id, $data)) {
                $_SESSION['success'] = 'Producto actualizado exitosamente';
                header('Location: index.php?controller=producto');
                exit;
            } else {
                $_SESSION['error'] = 'Error al actualizar el producto';
            }
        }
        
        include VIEW_PATH . '/admin/producto_form.php';
    }
    
    public function delete($id) {
        if ($this->productoModel->delete($id)) {
            $_SESSION['success'] = 'Producto eliminado exitosamente';
        } else {
            $_SESSION['error'] = 'Error al eliminar el producto';
        }
        
        header('Location: index.php?controller=producto');
        exit;
    }
    
    public function store() {
        $this->create();
    }
    
    public function update() {
        $id = $_POST['id'] ?? 0;
        $this->edit($id);
    }
}
?>
