<?php

namespace app\core\models\dao;

use PDO;
use app\core\models\dao\base\BaseDao;
use app\core\models\dto\OrderDto;
use app\core\models\dao\InterfaceDao;

final class OrderDao extends BaseDao implements InterfaceDao{
    
    public function __construct(\PDO $conn){
        parent::__construct($conn, 'ordenes');
    }

    public function save(array $data):void{
        $sql = "INSERT INTO {$this->table} (cliente_id, tipo_equipo_id, marca, modelo, numero_serie, falla, observaciones) VALUE (:cliente_id, :tipo_equipo_id, :marca, :modelo, :numero_serie, :falla, :observaciones)";
        $this->insertQuery($sql, $data);
    }

    public function update(array $data):void{
        $sql = "UPDATE {$this->table} SET tipo_equipo_id = :tipo_equipo_id,
            estado_id = :estado_id,
            marca = :marca, 
            modelo = :modelo,
            numero_serie = :numero_serie,
            observaciones = :observaciones,
            falla = :falla,
            importe_final = :importe_final,
            fecha_entrega = :fecha_entrega

            WHERE id = :id AND estado_id <> 5
        "; 

        $this->updateQuery($sql, $data);
    }

    public function load(int $id):array{
        $sql = "SELECT * FROM {$this->table}
            WHERE id = :id
        ";
        return $this->selectQuery($sql, ['id' => $id]);
    }

    public function delete(int $id): void
    {
        throw new \Exception('Las órdenes de trabajo no se pueden eliminar.');
    }

    public function list(array $filters):array{
        return $this->searchByFilter($filters);
    }

    private function searchByFilter(array $filters):array{
        [$where, $params] = $this->buildWhere($filters);

        $orden = $filters['pendientes'] ? 'ASC':'DESC';
        $limite = max(1,(int)$filters['offset']);
        $offset = max(0, (int)$filters['offset']);

        $sql = "SELECT * FROM {$this->table}
            {$where}
            ORDER BY fecha_ingreso {$orden}, id {$orden}
            LIMIT {$limite} OFFSET {$offset}
        ";
        return $this->selectQuery($sql, $params);
    }

    public function count(array $filters): int{
        [$where, $params] = $this->buildWhere($filters);

        $sql = "SELECT COUNT(*) AS total FROM {$this->table} {$where}";

        return (int) $this->selectQuery($sql, $params)[0]['total'];
    } 

    private function buildWhere(array $f):array{
        $where = [];
        $params = [];


        if($f['buscar'] !== ''){
            $opciones = [];

            if($f['numero'] > 0){
                $opciones[] = "id = :numero";
                $params['numero'] = $f['numero'];
            }
                
            if($f['cliente_ids']){
                $marca = [];
                foreach ($f['cliente_ids'] as $i => $idCliente) {
                    $marca[] = ":cli{$i}";
                    $params [":cli{$i}"] = (int)$idCliente;

                }
                $opciones[]="cliente_id IN (". implode(',', $marcas). ")";

            }

            $where[] = $opciones ? '(' . implode(' OR ', $opciones). ')' : '1 = 0'; 
        }

        if($f['estado'] > 0){
            $where[] = "estado_id = :estado";
            $params['estado'] = $f['estado']; 
        }

        if($f['tipo'] > 0){
            $where[] = "tipo_equipo_id = :tipo";
            $params['tipo'] = $f['tipo'];
        }

        if($f['desde'] !== ''){
            $where[] = "fecha_ingreso >= :desde";
            $params['desde'] = $f['desde'];
        }

        if($f['hasta'] !== ''){
            $where = "fecha_ingreso < DATE_ADD(:hasta, INTERVAL 1 DAY)";
            $params['hasta'] = $f['hasta'];
        }

        if($f['pendiente']){
            $where[] = "estado IN (3, 4)";
        }

        $sql = $where ? 'WHERE' . implode(' AND ', $where): '';
        return [$sql, $params];
    }

    // Cantidad de órdenes de un cliente (para saber si se lo puede eliminar)
    public function countByCustomer(int $customerId): int
    {
        $sql = "SELECT COUNT(*) AS total FROM {$this->table} WHERE cliente_id = :cliente_id";

        return (int) $this->selectQuery($sql, ['cliente_id' => $customerId])[0]['total'];
    }
}