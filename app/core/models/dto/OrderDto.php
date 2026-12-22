<?php

namespace app\core\models\dto;

final class OrderDto{
    private string $marca, $modelo, $falla;
    private ?string $numeroSerie, $observaciones, $fechaIngreso, $fechaEntrega;
    private ?float $montoFinal;
    private int $id, $estadoId, $tipoEquipoId, $clienteId;   


    public function __construct(array $data=[]){
        $this->setId($data['id'] ?? 0);
        $this->setEstadoId($data['estado_id'] ?? 1);
        $this->setTipoEquipoId($data['tipo_equipo_id'] ?? 0);
        $this->setClienteId($data['cliente_Id'] ?? 0);

        $this->setMarca($data['marca'] ?? '');
        $this->setModelo($data['modelo']  ?? '');
        $this->setFalla($data['falla']  ?? '');
        $this->setNumeroSerie($data['numero_serie'] ?? null);
        $this->setObservaciones($data['observaciones'] ?? null);
        $this->setFechaIngreso($data['fecha_ingreso'] ?? null);
        $this->setFechaEntrega($data['fecha_entrega'] ?? null);
        $this->setImporteFinal($data['importe_final'] ?? null);
    }

    /** GETTERS */
    public function getId():int{
        return $this->id;
    }

    public function getEstadoId():int{
        return $this->estadoId;
    }

    public function getClienteId():int{
        return $this->clienteId;
    }

    public function getTipoEquipoId():int{
        return $this->tipoEstadoId;
    }

    public function getMarca():string{
        return $this->marca;
    }

    public function getFalla():string{
        return $this->falla;
    }

    public function getModelo():string {
        return $this->modelo;
    }

    public function getObservacion():?string{
        return $this->observacion;
    }

    public function getNumeroSerie():?string{
        return $this->numeroSerie;
    }

    public function getFechaIngreso():?string{
        return $this->fechaIngreso;
    }

    public function getFechaEntrega():?string{
        return $this->fechaEntrega;
    }

    public function getMontoFinal():?float{
        return $this->montoFinal;
    }

    /**SETTERS */

    public function setId(int $id):void{
        $this->id = ($id > 0) ? $id : 0;
    }

    public function setClienteId(int $clienteId):void{
        $this->clienteId = ($clienteId > 0) ? $clienteId : 0;
    }

    public function setEstadoId(int $estadoId):void{
        $this->estadoId = ($estadoId > 0) ? $estadoId : 1;
    }

    PUBLIC function setTipoEquipoId(int $tipoEquipoId): void{
        $this->tipoEquipoId = ($tipoEquipoId > 0) ? $tipoEquipoId : 0;
    }

    public function setMarca(string $falla):void{
        $this->falla = trim($falla);

    }

    public function setModelo(string $modelo):void{
        $this->modelo = trim($modelo);
    }

    public function setNumeroSerie(?string $numeroSerie):void{
        $observacionesTrimeado = trim($observaciones);
        $this->observaciones = ($observaciones !== '') ? $observaciones : null;
    }

    public function setImporteFinal(float $importeFinal):void{
        $texto = trim($importeFinal);
       $texto = trim(str_replace(',', '.', (string)($valor ?? '')));

        if($texto === ''){
            $this->importeFinal = null;          // opcional hasta resolver la orden
            return;
        }
        if(!is_numeric($texto)){
            $this->importeFinal = null;
            $this->importeValido = false;        // el servicio lo informa como error
            return;
        }
        $this->importeFinal = round((float)$texto, 2);
    }

    public function setFechaIngreso(?string $fecha): void{
        $this->fechaIngreso = $fecha ?: null;    // la asigna la base de datos
    }

    public function setFechaEntrega(?string $fecha): void{
        $this->fechaEntrega = $fecha ?: null;    // la asigna el servicio al entregar
    }

    public function toArray(): array{
        return [
            'id'             => $this->getId(),
            'cliente_id'     => $this->getClienteId(),
            'tipo_equipo_id' => $this->getTipoEquipoId(),
            'estado_id'      => $this->getEstadoId(),
            'marca'          => $this->getMarca(),
            'modelo'         => $this->getModelo(),
            'numero_serie'   => $this->getNumeroSerie(),
            'falla'          => $this->getFalla(),
            'observaciones'  => $this->getObservaciones(),
            'importe_final'  => $this->getImporteFinal(),
            'fecha_ingreso'  => $this->getFechaIngreso(),
            'fecha_entrega'  => $this->getFechaEntrega(),
        ];
    }

    public function toArrayForSave():array{
        return[
            'cliente_id'     => $this->getClienteId(),
            'tipo_equipo_id' => $this->getTipoEquipoId(),
            'marca'          => $this->getMarca(),
            'modelo'         => $this->getModelo(),
            'numero_serie'   => $this->getNumeroSerie(),
            'falla'          => $this->getFalla(),
            'observaciones'  => $this->getObservaciones(),
        ];
    }

    public function toArrayForUpdate(): array{
        return [
            'id'             => $this->getId(),
            'tipo_equipo_id' => $this->getTipoEquipoId(),
            'estado_id'      => $this->getEstadoId(),
            'marca'          => $this->getMarca(),
            'modelo'         => $this->getModelo(),
            'numero_serie'   => $this->getNumeroSerie(),
            'falla'          => $this->getFalla(),
            'observaciones'  => $this->getObservaciones(),
            'importe_final'  => $this->getImporteFinal(),
            'fecha_entrega'  => $this->getFechaEntrega(),
        ];
    }
    
}


