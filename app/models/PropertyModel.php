<?php
namespace App\models;

use Config\database\Connection;
use PDO;
use Ramsey\Uuid\Uuid;

class PropertyModel {
    private $conn;
    private $table = 'propiedades';

    public function __construct() {
        $this->conn = Connection::connection();
    }

    public function create($data) {
        // 👇 AGREGAMOS usuario_nombre A LA CONSULTA
        $query = "INSERT INTO " . $this->table . " 
                (id, tipo_propiedad, direccion, ciudad, codigo_postal, precio, metros_cuadrados, habitaciones, banos, disponible, usuario_registro, usuario_nombre)
                VALUES 
                (:id, :tipo_propiedad, :direccion, :ciudad, :codigo_postal, :precio, :metros_cuadrados, :habitaciones, :banos, :disponible, :usuario_registro, :usuario_nombre)";

        $stmt = $this->conn->prepare($query);
        $uuid = Uuid::uuid4()->toString();

        $stmt->bindParam(':id', $uuid);
        // ... (resto de binds iguales) ...
        $stmt->bindParam(':tipo_propiedad', $data['tipo_propiedad']);
        $stmt->bindParam(':direccion', $data['direccion']);
        $stmt->bindParam(':ciudad', $data['ciudad']);
        $stmt->bindParam(':codigo_postal', $data['codigo_postal']);
        $stmt->bindParam(':precio', $data['precio']);
        $stmt->bindParam(':metros_cuadrados', $data['metros_cuadrados']);
        $stmt->bindParam(':habitaciones', $data['habitaciones']);
        $stmt->bindParam(':banos', $data['banos']);
        
        $disponible = isset($data['disponible']) ? $data['disponible'] : true;
        $stmt->bindValue(':disponible', $disponible, PDO::PARAM_BOOL);
        
        $stmt->bindParam(':usuario_registro', $data['usuario_registro']);
        
        // 👇 NUEVO BIND PARA EL NOMBRE (Si no viene, guardamos "Desconocido")
        $nombre = isset($data['usuario_nombre']) ? $data['usuario_nombre'] : 'Usuario';
        $stmt->bindParam(':usuario_nombre', $nombre);

        if($stmt->execute()) {
            return $uuid;
        }
        return false;
    }

    // Actualizar propiedad
    public function update($id, $data, $userId) {
        // Solo actualizamos si el ID coincide Y el usuario es el dueño
        $query = "UPDATE " . $this->table . " SET 
                    tipo_propiedad = :tipo_propiedad,
                    direccion = :direccion,
                    ciudad = :ciudad,
                    codigo_postal = :codigo_postal,
                    precio = :precio,
                    metros_cuadrados = :metros_cuadrados,
                    habitaciones = :habitaciones,
                    banos = :banos,
                    disponible = :disponible
                  WHERE id = :id AND usuario_registro = :uid";

        $stmt = $this->conn->prepare($query);

        // Bind de datos
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':uid', $userId); // Candado de seguridad

        $stmt->bindParam(':tipo_propiedad', $data['tipo_propiedad']);
        $stmt->bindParam(':direccion', $data['direccion']);
        $stmt->bindParam(':ciudad', $data['ciudad']);
        $stmt->bindParam(':codigo_postal', $data['codigo_postal']);
        $stmt->bindParam(':precio', $data['precio']);
        $stmt->bindParam(':metros_cuadrados', $data['metros_cuadrados']);
        $stmt->bindParam(':habitaciones', $data['habitaciones']);
        $stmt->bindParam(':banos', $data['banos']);

        $disponible = isset($data['disponible']) ? $data['disponible'] : true;
        $stmt->bindValue(':disponible', $disponible, \PDO::PARAM_BOOL);

        if($stmt->execute()) {
            // Verificamos si realmente se modificó alguna fila (si no, es que el ID no existe o no es del usuario)
            return $stmt->rowCount() > 0;
        }
        return false;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByUserId($userId) {
        $query = "SELECT * FROM " . $this->table . " WHERE usuario_registro = :uid ORDER BY fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}