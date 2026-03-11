<?php
require_once __DIR__ . '/../../config/database.php';

class Cliente {

    private $conn;
    private $table = "clientes";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $query = "SELECT * FROM ".$this->table." ORDER BY id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO ".$this->table." 
                  (nombre, fecha_primera_compra, direccion, edad, monto_gastado, numero_compras, numero_puntos_socio)
                  VALUES (:nombre, :fecha_primera_compra, :direccion, :edad, :monto_gastado, :numero_compras, :numero_puntos_socio)";
        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ':nombre' => $data['nombre'],
            ':fecha_primera_compra' => $data['fecha_primera_compra'],
            ':direccion' => $data['direccion'],
            ':edad' => $data['edad'],
            ':monto_gastado' => $data['monto_gastado'],
            ':numero_compras' => $data['numero_compras'],
            ':numero_puntos_socio' => $data['numero_puntos_socio']
        ]);
        return true;
    }

    public function getById($id) {
        $query = "SELECT * FROM ".$this->table." WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $query = "UPDATE ".$this->table." SET 
                  nombre=:nombre,
                  fecha_primera_compra=:fecha_primera_compra,
                  direccion=:direccion,
                  edad=:edad,
                  monto_gastado=:monto_gastado,
                  numero_compras=:numero_compras,
                  numero_puntos_socio=:numero_puntos_socio
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':nombre' => $data['nombre'],
            ':fecha_primera_compra' => $data['fecha_primera_compra'],
            ':direccion' => $data['direccion'],
            ':edad' => $data['edad'],
            ':monto_gastado' => $data['monto_gastado'],
            ':numero_compras' => $data['numero_compras'],
            ':numero_puntos_socio' => $data['numero_puntos_socio'],
            ':id' => $id
        ]);
        return true;
    }

    public function delete($id) {
        $query = "DELETE FROM ".$this->table." WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id'=>$id]);
        return true;
    }
}