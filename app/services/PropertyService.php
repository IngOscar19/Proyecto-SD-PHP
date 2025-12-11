<?php
namespace App\services;

use App\models\PropertyModel;

class PropertyService {
    private $propertyModel;

    public function __construct() {
        $this->propertyModel = new PropertyModel();
    }

    public function createProperty($data) {
        // 👇 CORRECCIÓN: Validamos los campos obligatorios reales de tu tabla
        if (empty($data['tipo_propiedad']) || empty($data['precio']) || empty($data['direccion'])) {
            return ['error' => true, 'msg' => 'Faltan datos obligatorios (tipo, precio o dirección)'];
        }

        // Llamar al modelo
        $propId = $this->propertyModel->create($data);

        if ($propId) {
            return ['error' => false, 'msg' => 'Propiedad creada exitosamente', 'id' => $propId];
        } else {
            return ['error' => true, 'msg' => 'Error al guardar en base de datos'];
        }
    }

    public function updateProperty($data, $userId) {
        // 1. Validar que venga el ID de la propiedad a editar
        if (empty($data['id'])) {
            return ['error' => true, 'msg' => 'Falta el ID de la propiedad'];
        }

        // 2. Validar datos mínimos (igual que en create)
        if (empty($data['tipo_propiedad']) || empty($data['precio']) || empty($data['direccion'])) {
            return ['error' => true, 'msg' => 'Faltan datos obligatorios'];
        }

        // 3. Llamar al modelo pasando el ID de la propiedad y el ID del usuario (para verificar propiedad)
        $updated = $this->propertyModel->update($data['id'], $data, $userId);

        if ($updated) {
            return ['error' => false, 'msg' => 'Propiedad actualizada correctamente'];
        } else {
            return ['error' => true, 'msg' => 'No se pudo actualizar. Verifica que la propiedad exista y te pertenezca.'];
        }
    }

    public function getAllProperties() {
        $data = $this->propertyModel->getAll();
        return ['error' => false, 'data' => $data];
    }

    public function getMyProperties($userId) {
        $data = $this->propertyModel->getByUserId($userId);
        return ['error' => false, 'data' => $data];
    }

    public function getPropertyById($id) {
        $data = $this->propertyModel->getById($id);
        if ($data) {
            return ['error' => false, 'data' => $data];
        }
        return ['error' => true, 'msg' => 'Propiedad no encontrada'];
    }

    public function deleteProperty($id) {
        if ($this->propertyModel->delete($id)) {
            return ['error' => false, 'msg' => 'Propiedad eliminada'];
        }
        return ['error' => true, 'msg' => 'No se pudo eliminar'];
    }
}