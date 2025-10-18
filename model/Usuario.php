<?php
class Usuario {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO usuarios (nombre, email, clave, direccion, telefono, role) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['nombre'],
            $data['email'],
            $data['clave'], // Sin cifrar - texto plano
            $data['direccion'] ?? '',
            $data['telefono'] ?? '',
            $data['role'] ?? 'cliente'
        ]);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE usuarios SET nombre = ?, email = ?, direccion = ?, telefono = ?";
        $params = [$data['nombre'], $data['email'], $data['direccion'], $data['telefono']];
        
        if (!empty($data['clave'])) {
            $sql .= ", clave = ?";
            $params[] = $data['clave']; // Sin cifrar - texto plano
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM usuarios ORDER BY fecha_registro DESC");
        return $stmt->fetchAll();
    }
    
    public function getByRole($role) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE role = ? ORDER BY fecha_registro DESC");
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }
    
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM usuarios");
        return $stmt->fetch()['total'];
    }
    
    public function countByRole($role) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM usuarios WHERE role = ?");
        $stmt->execute([$role]);
        return $stmt->fetch()['total'];
    }
    
    public function verifyPassword($password, $storedPassword) {
        return $password === $storedPassword; // Comparación directa sin cifrado
    }
}
?>
