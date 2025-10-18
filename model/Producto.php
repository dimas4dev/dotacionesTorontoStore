<?php
class Producto {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM producto ORDER BY fecha_creacion DESC");
        return $stmt->fetchAll();
    }
    
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM producto WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO producto (nombre, descripcion, imagen, precio, stock) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['imagen'] ?? '',
            $data['precio'],
            $data['stock']
        ]);
    }
    
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE producto 
            SET nombre = ?, descripcion = ?, imagen = ?, precio = ?, stock = ? 
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['imagen'] ?? '',
            $data['precio'],
            $data['stock'],
            $id
        ]);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM producto WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function search($term) {
        $stmt = $this->db->prepare("
            SELECT * FROM producto 
            WHERE nombre LIKE ? OR descripcion LIKE ? 
            ORDER BY fecha_creacion DESC
        ");
        $searchTerm = "%{$term}%";
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
    
    public function getFeatured($limit = 6) {
        $limit = (int)$limit; // Asegurar que sea un entero
        $stmt = $this->db->query("
            SELECT * FROM producto 
            WHERE stock > 0 
            ORDER BY fecha_creacion DESC 
            LIMIT $limit
        ");
        return $stmt->fetchAll();
    }
    
    public function getInStock() {
        $stmt = $this->db->query("SELECT * FROM producto WHERE stock > 0 ORDER BY fecha_creacion DESC");
        return $stmt->fetchAll();
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM producto");
        return $stmt->fetch()['total'];
    }
    
    public function countInStock() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM producto WHERE stock > 0");
        return $stmt->fetch()['total'];
    }
    
    public function updateStock($id, $cantidad) {
        $stmt = $this->db->prepare("UPDATE producto SET stock = stock - ? WHERE id = ?");
        return $stmt->execute([$cantidad, $id]);
    }
    
    public function getLowStock($threshold = 5) {
        $stmt = $this->db->prepare("SELECT * FROM producto WHERE stock <= ? ORDER BY stock ASC");
        $stmt->execute([$threshold]);
        return $stmt->fetchAll();
    }
}
?>
