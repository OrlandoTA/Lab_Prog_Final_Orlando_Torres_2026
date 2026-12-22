<?php

namespace app\core\models\dao;

use PDO;
use app\core\models\dao\base\BaseDao;
use app\core\models\dto\CustomerDto;
use app\core\models\dao\InterfaceDao;

final class CustomerDao extends BaseDao implements InterfaceDao{

    public function __construct(\PDO $conn){
        parent::__construct($conn, 'clientes');
    }

    public function save(array $data):void{
        $sql = "INSERT INTO {$this->table} 
            (dni, apellido, nombre, telefono, email, domicilio) VALUES
            (:dni, :apellido, :nombre, :telefono, :email, :domicilio)
        ";
        $this->insertQuery($sql, $data);
    }

    public function update(array $data):void{
        $sql = "UPDATE {$this->table} SET dni = :dni, apellido = :apellido, nombre = :nombre, telefono = :telefono, mail = :mail, domicilio = :domicilio
            WHERE   id = :id
        ";

        $this->updateQuery($sql, $data);
    }

    public function load(int $id):array{
        $sql = "SELECT * FROM 1this->table
            WHERE id = :id 
        ";

        return $this->selectQuery($sql, ['id' => $id]);
    }

    public function delete (int $id): void{
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
    }

    public function list(array $filters):array{
        return $this->searchByFilters($filters);
    }

    private function searchByFilters(array $filters):array{
        $condiciones = [];
        $parametros = [];

        if(!empty($filters['buscar'])){
            // Entre paréntesis para que el OR no se mezcle con otras condiciones.
            // Cada :buscar lleva un nombre distinto porque no conviene repetir el mismo parámetro.
            $condiciones[] = "(nombre LIKE :buscar1 OR dni LIKE :buscar2 OR apellido LIKE :buscar3
                              OR CONCAT(apellido, ' ', nombre) LIKE :buscar4
                              OR CONCAT(nombre, ' ', apellido) LIKE :buscar5)";

            $like = "%" . $filters['buscar'] . "%";
            $parametros['buscar1'] = $like;
            $parametros['buscar2'] = $like;
            $parametros['buscar3'] = $like;
            $parametros['buscar4'] = $like;
            $parametros['buscar5'] = $like;
        }

        $sql = "SELECT * FROM {$this->table}";

        // Las condiciones se agregan a la consulta
        if($condiciones){
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }

        $sql .= " ORDER BY apellido, nombre";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /* ---- Los usa OrderService para mostrar y buscar órdenes ---- */

    // Clientes por una lista de ids (para completar los datos de las órdenes)
    public function listByIds(array $ids): array{
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if(!$ids){
            return [];
        }
        $marcas = implode(',', array_fill(0, count($ids), '?'));

        $sql = "SELECT id, dni, apellido, nombre, telefono FROM {$this->table}
                WHERE id IN ({$marcas})";

        return $this->selectQuery($sql, $ids);
    }

    // Ids de los clientes que coinciden con DNI, apellido o nombre
    public function searchIds(string $buscar): array{
        $filas = $this->searchByFilters(['buscar' => $buscar]);

        return array_map(fn($fila) => (int)$fila['id'], $filas);
    }

    
    
}